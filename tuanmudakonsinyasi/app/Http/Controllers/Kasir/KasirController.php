<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\StokHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class KasirController extends Controller
{
    public function index()
    {
        $produks = Produk::with('user', 'stokHistories')->get()->map(function($produk) {
            $produk->stok_sekarang = $produk->stokHistories->sum('jumlah');
            return $produk;
        });

        $kategoris = $produks->pluck('kategori')->unique()->sort()->values();

        return view('kasir.kasir-transaksi', compact('produks', 'kategoris'));
    }

    // Laporan Kasir (sama seperti riwayat penjualan pemilik)
    public function laporan(Request $request)
    {
        $filterMode = $request->get('filter', 'hari');
        if (!in_array($filterMode, ['hari', 'bulan'])) {
            $filterMode = 'hari';
        }

        $selectedDate = $request->get('tanggal', now()->toDateString());
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
            $selectedDate = now()->toDateString();
        }

        $selectedMonth = $request->get('bulan', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        [$selectedYearValue, $selectedMonthValue] = array_map('intval', explode('-', $selectedMonth));
        if ($selectedMonthValue < 1 || $selectedMonthValue > 12) {
            $selectedYearValue = (int) now()->format('Y');
            $selectedMonthValue = (int) now()->format('m');
            $selectedMonth = sprintf('%04d-%02d', $selectedYearValue, $selectedMonthValue);
        }

        $query = Transaksi::with('details.produk');

        if ($filterMode === 'hari') {
            $query->whereDate('created_at', $selectedDate);
        } else {
            $query->whereYear('created_at', $selectedYearValue)
                  ->whereMonth('created_at', $selectedMonthValue);
        }

        $totalPenjualan = (clone $query)->sum('total_harga');
        $jumlahTransaksi = (clone $query)->count();
        $riwayatPenjualan = $query->latest()->paginate(10)->withQueryString();

        return view('kasir.kasir-laporan', compact(
            'filterMode',
            'selectedDate',
            'selectedMonth',
            'riwayatPenjualan',
            'totalPenjualan',
            'jumlahTransaksi'
        ));
    }

    public function store(Request $request)
    {
        $items = json_decode($request->items, true);

        if (!$items || count($items) == 0) {
            return redirect()->back()->with('error', 'Keranjang masih kosong!');
        }

        $bayar = (int) str_replace('.', '', $request->bayar);

        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' . strtoupper(uniqid()),
                'total_harga'    => $request->total_harga,
                'bayar'          => $bayar,
                'kembalian'      => $bayar - $request->total_harga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'user_id'        => Auth::id(),
            ]);

            foreach ($items as $item) {
                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $item['id'],
                    'jumlah'       => $item['qty'],
                    'harga_satuan' => $item['harga'],
                    'subtotal'     => $item['harga'] * $item['qty'],
                ]);

                // OTOMATIS POTONG STOK
                StokHistory::create([
                    'produk_id'  => $item['id'],
                    'jumlah'     => -$item['qty'],
                    'keterangan' => 'TERJUAL: (' . $transaksi->kode_transaksi . ')'
                ]);
            }

            DB::commit();
            return redirect()->back()->with('nota_sukses', $transaksi->load('details.produk'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}