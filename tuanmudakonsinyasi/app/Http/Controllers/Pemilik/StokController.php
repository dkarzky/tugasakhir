<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\StokHistory;
use Carbon\Carbon;

class StokController extends Controller
{
    public function index(Request $request) {
        $tab = $request->get('tab', 'stok');
        if (!in_array($tab, ['stok', 'riwayat'])) {
            $tab = 'stok';
        }

        // Hanya produk kedai (pemilik, bukan penitip)
        $produks = Produk::with('stokHistories', 'user', 'penitip')
            ->whereHas('penitip', fn($q) => $q->where('role', 'pemilik'))
            ->orWhereNull('penitip_id')
            ->get()
            ->map(function($produk) {
                $produk->total_stok = $produk->stokHistories->sum('jumlah');
                return $produk;
            });

        // Riwayat stok hari ini (untuk tab stok)
        $histories = StokHistory::with('produk')
            ->whereHas('produk', function($q) {
                $q->whereHas('penitip', fn($sq) => $sq->where('role', 'pemilik'))
                  ->orWhereNull('penitip_id');
            })
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->get();

        // Semua riwayat (untuk tab riwayat)
        $allHistories = StokHistory::with('produk')
            ->whereHas('produk', function($q) {
                $q->whereHas('penitip', fn($sq) => $sq->where('role', 'pemilik'))
                  ->orWhereNull('penitip_id');
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('pemilik.kelola-stok', compact('produks', 'histories', 'allHistories', 'tab'));
    }

    public function laporan(Request $request) 
    {
        $query = StokHistory::with('produk')->latest();

        $filterType = $request->query('filter_type', 'hari');
        $tanggal = $request->query('tanggal');
        $bulan = $request->query('bulan');

        if ($filterType === 'hari' && !empty($tanggal)) {
            $query->whereDate('created_at', $tanggal);
        }

        if ($filterType === 'bulan' && !empty($bulan)) {
            $parsedBulan = Carbon::createFromFormat('Y-m', $bulan);
            $query->whereYear('created_at', $parsedBulan->year)
                ->whereMonth('created_at', $parsedBulan->month);
        }

        $totalMasuk = (clone $query)->where('jumlah', '>', 0)->sum('jumlah');
        $totalKeluar = abs((clone $query)->where('jumlah', '<', 0)->sum('jumlah'));
        $totalAktivitas = (clone $query)->count();
        $allHistories = $query->paginate(20)->withQueryString();
        
        return view('pemilik.laporan-stok', compact(
            'allHistories',
            'filterType',
            'tanggal',
            'bulan',
            'totalMasuk',
            'totalKeluar',
            'totalAktivitas'
        ));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'produk_id' => 'required',
            'jumlah'    => 'required|numeric|min:1',
            'tipe'      => 'required|in:masuk,retur',
        ]);

        $jumlah = ($request->tipe == 'retur') ? -$request->jumlah : $request->jumlah;
        $label = ($request->tipe == 'masuk') ? 'MASUK' : 'RETUR';
        $isiKeterangan = $request->keterangan ?? ($request->tipe == 'masuk' ? 'Penambahan Stok' : 'Barang Retur');
        $keteranganFinal = $label . ' | ' . $isiKeterangan;

        StokHistory::create([
            'produk_id'  => $request->produk_id,
            'jumlah'     => $jumlah,
            'keterangan' => $keteranganFinal,
        ]);

        return redirect()->back()->with('success', 'Stok berhasil diperbarui! 📦');
    }
}