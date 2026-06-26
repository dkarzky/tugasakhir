<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TransaksiDetail;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KonsinyasiController extends Controller
{
    public function riwayat(Request $request)
    {
        $query = Payout::with('penitip')->latest('tanggal_bayar')->latest('id');

        $filterType = $request->query('filter_type', 'hari');
        $tanggal = $request->query('tanggal');
        $bulan = $request->query('bulan');
        $penitipId = $request->query('penitip_id');

        if (!empty($penitipId)) {
            $query->where('penitip_id', $penitipId);
        }

        if ($filterType === 'hari' && !empty($tanggal)) {
            $query->whereDate('tanggal_bayar', $tanggal);
        }

        if ($filterType === 'bulan' && !empty($bulan)) {
            $parsedBulan = Carbon::createFromFormat('Y-m', $bulan);
            $query->whereYear('tanggal_bayar', $parsedBulan->year)
                ->whereMonth('tanggal_bayar', $parsedBulan->month);
        }

        $totalPayout = (clone $query)->sum('nominal_payout');
        $riwayats = $query->paginate(20)->withQueryString();
        $penitips = User::where('role', 'penitip')->orderBy('name')->get(['id', 'name']);

        return view('pemilik.pemilik-riwayatpayout', compact(
            'riwayats',
            'penitips',
            'filterType',
            'tanggal',
            'bulan',
            'penitipId',
            'totalPayout'
        ));
    }

    public function bukti(Payout $payout)
    {
        $path = $this->normalizeBuktiPath($payout->bukti_pembayaran);

        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($path));
    }

    private function normalizeBuktiPath(?string $rawPath): ?string
    {
        if (empty($rawPath)) {
            return null;
        }

        $path = str_replace('\\\\', '/', $rawPath);
        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        if (str_starts_with($path, 'public/')) {
            $path = substr($path, strlen('public/'));
        }

        return ltrim($path, '/');
    }

    public function index()
    {
        $penitips = User::where('role', 'penitip')->get();
        $data_payout = $penitips->map(function ($penitip) {
            $stats = DB::table('transaksi_details')
                ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
                ->where('produks.user_id', $penitip->id)
                ->select(
                    DB::raw('SUM(transaksi_details.jumlah) as total_qty_terjual'),
                    DB::raw('SUM(transaksi_details.jumlah * produks.harga_beli) as total_hak_penitip')
                )->first();

            $totalPayout = DB::table('payouts')
                ->where('penitip_id', $penitip->id)
                ->sum('nominal_payout');

            // Barang hilang
            $barangHilang = \App\Models\ReturPenitip::where('penitip_id', $penitip->id)
                ->where('hilang', '>', 0)
                ->with('produk')
                ->get();

            $totalGantiRugi = $barangHilang->sum('ganti_rugi');

            $totalHak = (int) ($stats->total_hak_penitip ?? 0) + $totalGantiRugi;
            $saldoPayout = max($totalHak - (int) $totalPayout, 0);
            $totalQty = (int) ($stats->total_qty_terjual ?? 0);

            // Detail per produk: nama, qty terjual, omzet (SEMUA produk penitip, termasuk yg belum terjual)
            $semuaProduk = \App\Models\Produk::where('penitip_id', $penitip->id)->get();
            $detailProduk = $semuaProduk->map(function($produk) {
                $qtyTerjual = (int) DB::table('transaksi_details')
                    ->where('produk_id', $produk->id)
                    ->sum('jumlah');
                $omzet = $qtyTerjual * ($produk->harga_beli ?? 0);
                return (object) [
                    'nama_produk' => $produk->nama_produk,
                    'harga_beli' => $produk->harga_beli,
                    'qty_terjual' => $qtyTerjual,
                    'omzet_produk' => $omzet,
                ];
            });



            return [
                'id'              => $penitip->id,
                'nama'            => $penitip->name,
                'no_hp'           => $penitip->no_hp,
                'qty_laku'        => $totalQty,
                'omzet_kotor'     => $totalHak,
                'saldo_payout'    => $saldoPayout,
                'detail_produk'   => $detailProduk,
                'barang_hilang'   => $barangHilang,
                'total_ganti_rugi' => $totalGantiRugi,
            ];
        });

        return view('pemilik.pemilik-konsinyasi', compact('data_payout'));
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'nominal_payout' => 'required|numeric|min:1',
            'bukti_pembayaran' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        try {
            DB::transaction(function () use ($id, $request) {
                $storedBuktiPath = $this->normalizeBuktiPath(
                    $request->file('bukti_pembayaran')->store('payouts', 'public')
                );

                Payout::create([
                    'penitip_id'         => $id,
                    'nominal_payout'     => $request->nominal_payout,
                    'bukti_pembayaran'   => $storedBuktiPath,
                    'tanggal_bayar'      => now(),
                ]);
            });

            return redirect()->back()->with('success', 'Pembayaran payout berhasil!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}