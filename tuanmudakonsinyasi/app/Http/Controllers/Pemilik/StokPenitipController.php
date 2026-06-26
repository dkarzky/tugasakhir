<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\StokPenitip;
use App\Models\ReturPenitip;
use App\Models\StokHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokPenitipController extends Controller
{
    public function index(Request $request)
    {
        // Produk milik penitip
        $produkPenitip = Produk::with('penitip')
            ->whereHas('penitip', fn($q) => $q->where('role', 'penitip'))
            ->orderBy('nama_produk')
            ->get();

        // Daftar penitip
        $penitips = User::where('role', 'penitip')->orderBy('name')->get();

        // Riwayat stok penitip (hanya yang aktif)
        $stokPenitips = StokPenitip::with(['produk', 'penitip'])
            ->where('status', 'aktif')
            ->latest()
            ->paginate(20);

        // Summary: stok per produk penitip (hanya aktif)
        $summaryStok = StokPenitip::selectRaw('produk_id, SUM(jumlah) as total_stok, MIN(tanggal_kadaluarsa) as kadaluarsa_terdekat')
            ->where('status', 'aktif')
            ->groupBy('produk_id')
            ->with('produk.penitip')
            ->get();

        // Riwayat retur (SEMUA, tanpa limit)
        $returHistory = ReturPenitip::with(['produk', 'penitip'])
            ->latest()
            ->get();

        return view('pemilik.stok-penitip', compact('produkPenitip', 'penitips', 'stokPenitips', 'summaryStok', 'returHistory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_kadaluarsa' => 'nullable|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $produk = Produk::with('penitip')->findOrFail($request->produk_id);

        StokPenitip::create([
            'produk_id' => $request->produk_id,
            'penitip_id' => $produk->penitip_id,
            'jumlah' => $request->jumlah,
            'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            'keterangan' => $request->keterangan ?? 'Stok masuk penitip',
            'status' => 'aktif',
        ]);

        // Tambahkan ke stok_histories agar terhitung di stok real-time
        StokHistory::create([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'keterangan' => 'MASUK | Stok Penitip - ' . ($request->keterangan ?? 'Titipan baru'),
        ]);

        return redirect()->back()->with('success', 'Stok penitip berhasil ditambahkan! 📦');
    }

    /**
     * Ambil data untuk modal proses retur (via AJAX)
     */
    public function getReturData(StokPenitip $stokPenitip)
    {
        $stokPenitip->load(['produk', 'penitip']);

        // Hitung terjual: dari transaksi_details untuk produk ini sejak stok diinput
        $terjual = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->where('transaksi_details.produk_id', $stokPenitip->produk_id)
            ->where('transaksis.created_at', '>=', $stokPenitip->created_at)
            ->sum('transaksi_details.jumlah');

        // Harga penitip (harga_beli dari produk)
        $hargaPenitip = $stokPenitip->produk->harga_beli ?? 0;

        $sisaSeharusnya = max($stokPenitip->jumlah - $terjual, 0);

        return response()->json([
            'id' => $stokPenitip->id,
            'produk_nama' => $stokPenitip->produk->nama_produk,
            'penitip_nama' => $stokPenitip->penitip->name,
            'stok_awal' => $stokPenitip->jumlah,
            'terjual' => (int) $terjual,
            'sisa_seharusnya' => $sisaSeharusnya,
            'harga_penitip' => $hargaPenitip,
            'tanggal_input' => $stokPenitip->created_at->format('d/m/Y'),
            'tanggal_kadaluarsa' => $stokPenitip->tanggal_kadaluarsa?->format('d/m/Y') ?? '-',
        ]);
    }

    /**
     * Proses retur barang penitip
     */
    public function prosesRetur(Request $request, StokPenitip $stokPenitip)
    {
        $request->validate([
            'diretur' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $stokPenitip->load('produk');

        // Hitung terjual
        $terjual = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->where('transaksi_details.produk_id', $stokPenitip->produk_id)
            ->where('transaksis.created_at', '>=', $stokPenitip->created_at)
            ->sum('transaksi_details.jumlah');

        $stokAwal = $stokPenitip->jumlah;
        $diretur = (int) $request->diretur;
        $sisaSeharusnya = max($stokAwal - $terjual, 0);
        $hilang = max($sisaSeharusnya - $diretur, 0);
        $hargaPenitip = $stokPenitip->produk->harga_beli ?? 0;
        $gantiRugi = $hilang * $hargaPenitip;

        // Simpan record retur
        ReturPenitip::create([
            'stok_penitip_id' => $stokPenitip->id,
            'produk_id' => $stokPenitip->produk_id,
            'penitip_id' => $stokPenitip->penitip_id,
            'stok_awal' => $stokAwal,
            'terjual' => (int) $terjual,
            'diretur' => $diretur,
            'hilang' => $hilang,
            'harga_penitip' => $hargaPenitip,
            'ganti_rugi' => $gantiRugi,
            'keterangan' => $request->keterangan,
        ]);

        // Update status menjadi diretur (JANGAN delete, karena retur_penitips FK cascade)
        $stokPenitip->status = 'diretur';
        $stokPenitip->save();

        // Kurangi stok di stok_histories (retur)
        if ($diretur > 0) {
            StokHistory::create([
                'produk_id' => $stokPenitip->produk_id,
                'jumlah' => -$diretur,
                'keterangan' => 'RETUR | Dikembalikan ke penitip',
            ]);
        }

        // Kalau ada barang hilang, juga kurangi dari stok
        if ($hilang > 0) {
            StokHistory::create([
                'produk_id' => $stokPenitip->produk_id,
                'jumlah' => -$hilang,
                'keterangan' => 'HILANG | Barang hilang - ganti rugi Rp ' . number_format($gantiRugi, 0, ',', '.'),
            ]);
        }

        $message = "Retur berhasil diproses.";
        if ($hilang > 0) {
            $message .= " ⚠️ Ada {$hilang} barang hilang, ganti rugi: Rp " . number_format($gantiRugi, 0, ',', '.');
        }

        return redirect()->back()->with('success', $message);
    }

    public function destroy(StokPenitip $stokPenitip)
    {
        $stokPenitip->delete();
        return redirect()->back()->with('success', 'Data stok penitip berhasil dihapus.');
    }
}
