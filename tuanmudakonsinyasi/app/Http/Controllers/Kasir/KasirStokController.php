<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\StokHistory;
use App\Models\StokPenitip;
use App\Models\ReturPenitip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirStokController extends Controller
{
    /**
     * Stok Kedai — sama seperti pemilik
     */
    public function stokKedai(Request $request)
    {
        $tab = $request->get('tab', 'stok');
        if (!in_array($tab, ['stok', 'riwayat'])) $tab = 'stok';

        $produks = Produk::with('stokHistories', 'user', 'penitip')
            ->whereHas('penitip', fn($q) => $q->where('role', 'pemilik'))
            ->orWhereNull('penitip_id')
            ->get()
            ->map(function($produk) {
                $produk->total_stok = $produk->stokHistories->sum('jumlah');
                return $produk;
            });

        $histories = StokHistory::with('produk')
            ->whereHas('produk', function($q) {
                $q->whereHas('penitip', fn($sq) => $sq->where('role', 'pemilik'))
                  ->orWhereNull('penitip_id');
            })
            ->whereDate('created_at', Carbon::today())
            ->latest()->get();

        $allHistories = StokHistory::with('produk')
            ->whereHas('produk', function($q) {
                $q->whereHas('penitip', fn($sq) => $sq->where('role', 'pemilik'))
                  ->orWhereNull('penitip_id');
            })
            ->latest()->paginate(20)->withQueryString();

        return view('kasir.kasir-stok-kedai', compact('produks', 'histories', 'allHistories', 'tab'));
    }

    public function storeStokKedai(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'tipe' => 'required|in:masuk,retur',
        ]);

        $jumlah = ($request->tipe == 'retur') ? -$request->jumlah : $request->jumlah;
        $label = ($request->tipe == 'masuk') ? 'MASUK' : 'KELUAR';
        $isiKeterangan = $request->keterangan ?? ($request->tipe == 'masuk' ? 'Penambahan Stok' : 'Barang Keluar');

        StokHistory::create([
            'produk_id' => $request->produk_id,
            'jumlah' => $jumlah,
            'keterangan' => $label . ' | ' . $isiKeterangan,
        ]);

        return redirect()->back()->with('success', 'Stok berhasil diperbarui! 📦');
    }

    /**
     * Stok Penitip — sama seperti pemilik
     */
    public function stokPenitip(Request $request)
    {
        $produkPenitip = Produk::with('penitip')
            ->whereHas('penitip', fn($q) => $q->where('role', 'penitip'))
            ->orderBy('nama_produk')->get();

        $penitips = User::where('role', 'penitip')->orderBy('name')->get();

        $stokPenitips = StokPenitip::with(['produk', 'penitip'])
            ->where('status', 'aktif')->latest()->paginate(20);

        $summaryStok = StokPenitip::selectRaw('produk_id, SUM(jumlah) as total_stok, MIN(tanggal_kadaluarsa) as kadaluarsa_terdekat')
            ->where('status', 'aktif')->groupBy('produk_id')
            ->with('produk.penitip')->get();

        $returHistory = ReturPenitip::with(['produk', 'penitip'])->latest()->get();

        return view('kasir.kasir-stok-penitip', compact('produkPenitip', 'penitips', 'stokPenitips', 'summaryStok', 'returHistory'));
    }

    public function storeStokPenitip(Request $request)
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

        StokHistory::create([
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'keterangan' => 'MASUK | Stok Penitip - ' . ($request->keterangan ?? 'Titipan baru'),
        ]);

        return redirect()->back()->with('success', 'Stok penitip berhasil ditambahkan! 📦');
    }

    public function getReturData(StokPenitip $stokPenitip)
    {
        $stokPenitip->load(['produk', 'penitip']);

        $terjual = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->where('transaksi_details.produk_id', $stokPenitip->produk_id)
            ->where('transaksis.created_at', '>=', $stokPenitip->created_at)
            ->sum('transaksi_details.jumlah');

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
        ]);
    }

    public function prosesRetur(Request $request, StokPenitip $stokPenitip)
    {
        $request->validate([
            'diretur' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $stokPenitip->load('produk');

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

        $stokPenitip->status = 'diretur';
        $stokPenitip->save();

        if ($diretur > 0) {
            StokHistory::create([
                'produk_id' => $stokPenitip->produk_id,
                'jumlah' => -$diretur,
                'keterangan' => 'RETUR | Dikembalikan ke penitip',
            ]);
        }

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
}
