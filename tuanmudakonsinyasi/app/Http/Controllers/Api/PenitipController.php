<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class PenitipController extends Controller
{
    public function akun(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function updateAkun(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil diperbarui.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $totalHak = DB::table('transaksi_details')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->sum(DB::raw('transaksi_details.jumlah * produks.harga_beli')) ?: 0;

        $totalDitarik = DB::table('payouts')
            ->where('penitip_id', $user->id)
            ->sum('nominal_payout') ?: 0;

        $saldoAkanDatang = max((int) $totalHak - (int) $totalDitarik, 0);

        $totalQtyLaku = DB::table('transaksi_details')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->sum('transaksi_details.jumlah') ?: 0;

        // Stok dihitung dari stok_histories karena tabel produks tidak punya kolom stok.
        $totalStok = DB::table('stok_histories')
            ->join('produks', 'produks.id', '=', 'stok_histories.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->sum('stok_histories.jumlah') ?: 0;

        $stok_logs = DB::table('stok_histories')
            ->join('produks', 'produks.id', '=', 'stok_histories.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->whereDate('stok_histories.created_at', $today)
            ->where(function ($q) {
                $q->where('stok_histories.keterangan', 'like', 'MASUK | %')
                    ->orWhere('stok_histories.keterangan', 'like', 'RETUR | %');
            })
            ->select(
                'produks.nama_produk',
                DB::raw('ABS(stok_histories.jumlah) as qty'),
                DB::raw("CASE WHEN stok_histories.jumlah > 0 THEN 'setor' ELSE 'retur' END as tipe"),
                DB::raw("DATE_FORMAT(stok_histories.created_at, '%H:%i') as jam"),
                'stok_histories.created_at as sorting'
            );

        $aktivitas_hari_ini = DB::table('transaksi_details')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->whereDate('transaksi_details.created_at', $today)
            ->select(
                'produks.nama_produk',
                'transaksi_details.jumlah as qty',
                DB::raw("'terjual' as tipe"),
                DB::raw("DATE_FORMAT(transaksi_details.created_at, '%H:%i') as jam"),
                'transaksi_details.created_at as sorting'
            )
            ->unionAll($stok_logs)
            ->orderBy('sorting', 'desc')
            ->get();

        $produks = DB::table('produks')->where('penitip_id', $user->id)->get();
        $list_stok_detail = [];

        foreach ($produks as $produk) {
            $batch = DB::table('stok_penitips')
                ->where('produk_id', $produk->id)
                ->where('status', 'aktif')
                ->orderBy('tanggal_kadaluarsa', 'asc')
                ->first();

            $sisaStok = max((int) DB::table('stok_histories')->where('produk_id', $produk->id)->sum('jumlah'), 0);

            if ($sisaStok > 0 && $batch) {
                $status = 'Aktif';
                if ($batch->tanggal_kadaluarsa) {
                    $sisaHari = Carbon::now('Asia/Jakarta')->startOfDay()->diffInDays(Carbon::parse($batch->tanggal_kadaluarsa)->startOfDay(), false);
                    if ($sisaHari <= 0) {
                        $status = 'Kadaluarsa';
                    } elseif ($sisaHari <= 5) {
                        $status = 'Segera Kadaluarsa';
                    }
                }
                
                $list_stok_detail[] = [
                    'nama_produk' => $produk->nama_produk,
                    'sisa_stok' => $sisaStok,
                    'tanggal_setor' => Carbon::parse($batch->created_at)->format('Y-m-d'),
                    'tanggal_kadaluarsa' => $batch->tanggal_kadaluarsa,
                    'status' => $status
                ];
            } else {
                $list_stok_detail[] = [
                    'nama_produk' => $produk->nama_produk,
                    'sisa_stok' => 0,
                    'tanggal_setor' => null,
                    'tanggal_kadaluarsa' => null,
                    'status' => 'Kosong'
                ];
            }
        }

        $list_produk = DB::table('produks')
            ->where('penitip_id', $user->id)
            ->select(
                'nama_produk',
                DB::raw('(SELECT COALESCE(SUM(jumlah), 0) FROM stok_histories WHERE produk_id = produks.id) as stok'),
                DB::raw("(SELECT COALESCE(SUM(jumlah), 0) FROM transaksi_details WHERE produk_id = produks.id) as terjual"),
                'harga_beli as harga_satuan',
                DB::raw("(SELECT COALESCE(SUM(jumlah * produks.harga_beli), 0) FROM transaksi_details WHERE produk_id = produks.id) as pendapatan")
            )->get();

        return response()->json([
            'success' => true,
            'data' => [
                'nama_mitra' => (string)$user->name,
                'total_qty_laku' => (int)$totalQtyLaku,
                'saldo_akan_datang' => (int)$saldoAkanDatang,
                'total_ditarik' => (int)$totalDitarik,
                'total_stok' => (int)$totalStok,
                'laku_hari_ini' => $aktivitas_hari_ini,
                'list_produk' => $list_produk,
                'list_stok_detail' => $list_stok_detail
            ]
        ]);
    }

    public function payout(Request $request)
    {
        $user = $request->user();
        $tanggal = $request->query('tanggal');
        $bulan = $request->query('bulan');

        $query = Payout::query()
            ->where('penitip_id', $user->id)
            ->orderByDesc('tanggal_bayar')
            ->orderByDesc('id');

        if (!empty($tanggal)) {
            $query->whereDate('tanggal_bayar', $tanggal);
        }

        if (!empty($bulan)) {
            $parsedBulan = Carbon::createFromFormat('Y-m', $bulan);
            $query->whereYear('tanggal_bayar', $parsedBulan->year)
                ->whereMonth('tanggal_bayar', $parsedBulan->month);
        }

        $totalNominal = (clone $query)->sum('nominal_payout');
        $totalTransaksi = (clone $query)->count();
        $baseUrl = $request->getSchemeAndHttpHost();

        $rows = $query->get([
            'id',
            'nominal_payout',
            'tanggal_bayar',
            'bukti_pembayaran',
        ])->map(function ($row) use ($baseUrl) {
            $path = $this->normalizeBuktiPath($row->bukti_pembayaran);
            $row->bukti_url = $path ? $baseUrl . '/storage/' . $path : null;
            return $row;
        });

        return response()->json([
            'success' => true,
            'summary' => [
                'total_nominal' => (int) $totalNominal,
                'total_transaksi' => (int) $totalTransaksi,
            ],
            'data' => $rows,
        ]);
    }

    public function riwayatProduk(Request $request)
    {
        $user = $request->user();
        $tanggal = $request->query('tanggal');
        $bulan = $request->query('bulan');

        $stokLogs = DB::table('stok_histories')
            ->join('produks', 'produks.id', '=', 'stok_histories.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->where(function ($q) {
                $q->where('stok_histories.keterangan', 'like', 'MASUK | %')
                    ->orWhere('stok_histories.keterangan', 'like', 'RETUR | %');
            })
            ->when(!empty($tanggal), function ($q) use ($tanggal) {
                $q->whereDate('stok_histories.created_at', $tanggal);
            })
            ->when(!empty($bulan), function ($q) use ($bulan) {
                $parsedBulan = Carbon::createFromFormat('Y-m', $bulan);
                $q->whereYear('stok_histories.created_at', $parsedBulan->year)
                    ->whereMonth('stok_histories.created_at', $parsedBulan->month);
            })
            ->select(
                'produks.nama_produk',
                DB::raw('ABS(stok_histories.jumlah) as qty'),
                DB::raw("CASE WHEN stok_histories.jumlah > 0 THEN 'setor' ELSE 'retur' END as tipe"),
                DB::raw("DATE_FORMAT(stok_histories.created_at, '%H:%i') as jam"),
                'stok_histories.created_at as sorting'
            );

        $riwayat = DB::table('transaksi_details')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->where('produks.penitip_id', $user->id)
            ->when(!empty($tanggal), function ($q) use ($tanggal) {
                $q->whereDate('transaksi_details.created_at', $tanggal);
            })
            ->when(!empty($bulan), function ($q) use ($bulan) {
                $parsedBulan = Carbon::createFromFormat('Y-m', $bulan);
                $q->whereYear('transaksi_details.created_at', $parsedBulan->year)
                    ->whereMonth('transaksi_details.created_at', $parsedBulan->month);
            })
            ->select(
                'produks.nama_produk',
                'transaksi_details.jumlah as qty',
                DB::raw("'terjual' as tipe"),
                DB::raw("DATE_FORMAT(transaksi_details.created_at, '%H:%i') as jam"),
                'transaksi_details.created_at as sorting'
            )
            ->unionAll($stokLogs)
            ->orderBy('sorting', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'nama_produk' => $item->nama_produk,
                    'qty' => (int) $item->qty,
                    'tipe' => $item->tipe,
                    'jam' => $item->jam,
                ];
            })
            ->values();

        $summary = [
            'total_aktivitas' => (int) $riwayat->count(),
            'total_qty' => (int) $riwayat->sum('qty'),
            'total_setor' => (int) $riwayat->where('tipe', 'setor')->sum('qty'),
            'total_retur' => (int) $riwayat->where('tipe', 'retur')->sum('qty'),
            'total_terjual' => (int) $riwayat->where('tipe', 'terjual')->sum('qty'),
        ];

        return response()->json([
            'success' => true,
            'summary' => $summary,
            'data' => $riwayat,
        ]);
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
}