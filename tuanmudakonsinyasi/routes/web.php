<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pemilik\UserController; 
use App\Http\Controllers\Pemilik\ProdukController;
use App\Http\Controllers\Pemilik\StokController; 
use App\Http\Controllers\Pemilik\StokPenitipController;
use App\Http\Controllers\Pemilik\KonsinyasiController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\ReturPenitip;
use Illuminate\Http\Request;
use Carbon\Carbon;

// 1. Redirect utama ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

/**
 * 2. DASHBOARD REDIRECTOR
 */
Route::get('/dashboard', function () {
    return Auth::user()->role === 'pemilik' 
        ? redirect()->route('pemilik.dashboard') 
        : redirect()->route('kasir.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// --- 3. ROUTE KHUSUS PEMILIK ---
Route::middleware(['auth', 'role:pemilik'])->group(function () {
    
    // Dashboard Pemilik
    Route::get('/pemilik/dashboard', function () {
        $today = now()->today();
        $totalProduk = Produk::count(); 
        
        $pendapatanHariIni = Transaksi::whereDate('created_at', $today)->sum('total_harga');

        $terjualHariIni = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->whereDate('transaksis.created_at', $today)
            ->sum('transaksi_details.jumlah') ?? 0;

        $produkTerlarisHariIni = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->whereDate('transaksis.created_at', $today)
            ->select('produks.nama_produk', DB::raw('SUM(transaksi_details.jumlah) as total_terjual'))
            ->groupBy('produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->first();

        $produkTerlarisHariIniNama = $produkTerlarisHariIni->nama_produk ?? 'Belum ada penjualan hari ini';
        $produkTerlarisHariIniQty = $produkTerlarisHariIni->total_terjual ?? 0;

        $labaHariIni = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->whereDate('transaksis.created_at', $today)
            ->select(DB::raw('SUM((transaksi_details.harga_satuan - produks.harga_beli) * transaksi_details.jumlah) as total_laba'))
            ->first()->total_laba ?? 0;

        $transaksiHariIni = Transaksi::whereDate('created_at', $today)->count();

        return view('pemilik.pemilik-dashboard', compact(
            'pendapatanHariIni', 
            'terjualHariIni', 
            'produkTerlarisHariIniNama',
            'produkTerlarisHariIniQty',
            'labaHariIni', 
            'totalProduk', 
            'transaksiHariIni'
        ));
    })->name('pemilik.dashboard');

    // Riwayat Penjualan Pemilik (2 Tab: Penjualan Pemilik & Penjualan Penitip)
    Route::get('/pemilik/riwayat-penjualan', function (Request $request) {
        $filterMode = $request->get('filter', 'hari');
        if (!in_array($filterMode, ['hari', 'bulan'])) {
            $filterMode = 'hari';
        }

        $tab = $request->get('tab', 'pemilik');
        if (!in_array($tab, ['pemilik', 'penitip'])) {
            $tab = 'pemilik';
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

        // Query transaksi yang mengandung produk pemilik (penitip_id IS NULL)
        $pemilikQuery = Transaksi::whereHas('details.produk', function ($q) {
            $q->whereNull('penitip_id');
        });

        // Query transaksi yang mengandung produk penitip (penitip_id IS NOT NULL)
        $penitipQuery = Transaksi::whereHas('details.produk', function ($q) {
            $q->whereNotNull('penitip_id');
        });

        // Apply date filter ke kedua query
        if ($filterMode === 'hari') {
            $pemilikQuery->whereDate('created_at', $selectedDate);
            $penitipQuery->whereDate('created_at', $selectedDate);
        } else {
            $pemilikQuery->whereYear('created_at', $selectedYearValue)->whereMonth('created_at', $selectedMonthValue);
            $penitipQuery->whereYear('created_at', $selectedYearValue)->whereMonth('created_at', $selectedMonthValue);
        }

        // Summary untuk tab pemilik
        $totalPenjualanPemilik = (clone $pemilikQuery)->sum('total_harga');
        $jumlahTransaksiPemilik = (clone $pemilikQuery)->count();

        // Summary untuk tab penitip
        $totalPenjualanPenitip = (clone $penitipQuery)->sum('total_harga');
        $jumlahTransaksiPenitip = (clone $penitipQuery)->count();

        // Paginate berdasarkan tab aktif
        if ($tab === 'pemilik') {
            $riwayatPenjualan = $pemilikQuery->latest()->paginate(10)->withQueryString();
        } else {
            $riwayatPenjualan = $penitipQuery->with('details.produk.penitip')->latest()->paginate(10)->withQueryString();
        }

        return view('pemilik.pemilik-riwayatpenjualan', compact(
            'filterMode',
            'selectedDate',
            'selectedMonth',
            'riwayatPenjualan',
            'totalPenjualanPemilik',
            'jumlahTransaksiPemilik',
            'totalPenjualanPenitip',
            'jumlahTransaksiPenitip',
            'tab'
        ));
    })->name('pemilik.riwayat.penjualan');

    // CRUD Kelola User
    Route::controller(UserController::class)->group(function () {
        Route::get('/pemilik/users', 'index')->name('pemilik.users.index');
        Route::post('/pemilik/users', 'store')->name('pemilik.users.store');
        Route::patch('/pemilik/users/{user}', 'update')->name('pemilik.users.update');
        Route::delete('/pemilik/users/{user}', 'destroy')->name('pemilik.users.destroy');
    });

    // CRUD Kelola Produk
    Route::controller(ProdukController::class)->group(function () {
        Route::get('/pemilik/produks', 'index')->name('pemilik.produks.index');
        Route::post('/pemilik/produks', 'store')->name('pemilik.produks.store');
        Route::patch('/pemilik/produks/{produk}', 'update')->name('pemilik.produks.update');
        Route::delete('/pemilik/produks/{produk}', 'destroy')->name('pemilik.produks.destroy');
        Route::get('/pemilik/laporan-produk', 'laporan')->name('pemilik.laporan.produk');
    });

    // KELOLA STOK
    Route::controller(StokController::class)->group(function () {
        Route::get('/pemilik/stok', 'index')->name('pemilik.stok.index');
        Route::post('/pemilik/stok', 'store')->name('pemilik.stok.store');
        Route::get('/pemilik/laporan-stok', 'laporan')->name('pemilik.laporan.stok');
    });

    // STOK PENITIP
    Route::controller(StokPenitipController::class)->group(function () {
        Route::get('/pemilik/stok-penitip', 'index')->name('pemilik.stok-penitip.index');
        Route::post('/pemilik/stok-penitip', 'store')->name('pemilik.stok-penitip.store');
        Route::get('/pemilik/stok-penitip/{stokPenitip}/retur-data', 'getReturData')->name('pemilik.stok-penitip.retur-data');
        Route::post('/pemilik/stok-penitip/{stokPenitip}/retur', 'prosesRetur')->name('pemilik.stok-penitip.retur');
        Route::delete('/pemilik/stok-penitip/{stokPenitip}', 'destroy')->name('pemilik.stok-penitip.destroy');
    });

    // MENU KONSINYASI & PAYOUT (UPDATED)
    // MENU KONSINYASI & PAYOUT
    Route::controller(App\Http\Controllers\Pemilik\KonsinyasiController::class)->group(function () {
        Route::get('/pemilik/konsinyasi', 'index')->name('pemilik.konsinyasi.index');
        Route::get('/pemilik/payout/riwayat', 'riwayat')->name('pemilik.payout.riwayat');
        Route::get('/pemilik/payout/{payout}/bukti', 'bukti')->name('pemilik.payout.bukti');
        Route::post('/pemilik/konsinyasi/bayar/{id}', 'bayar')->name('pemilik.payout.bayar');
    });

    // MENU Keuangan (REVISI: Laba rugi berdasarkan barang terjual + margin)
    Route::get('/pemilik/keuangan', function (Request $request) {
        $ownerId = (int) Auth::id();

        $filterMode = $request->get('filter', 'bulan');
        if (!in_array($filterMode, ['hari', 'bulan'])) {
            $filterMode = 'bulan';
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

        // Query transaksi
        $transaksiQuery = Transaksi::query();
        $detailQuery = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id');

        if ($filterMode === 'hari') {
            $transaksiQuery->whereDate('created_at', $selectedDate);
            $detailQuery->whereDate('transaksis.created_at', $selectedDate);
        } else {
            $transaksiQuery->whereYear('created_at', $selectedYearValue)->whereMonth('created_at', $selectedMonthValue);
            $detailQuery->whereYear('transaksis.created_at', $selectedYearValue)->whereMonth('transaksis.created_at', $selectedMonthValue);
        }

        // Hitung omzet total
        $omzetTotal = (int) (clone $transaksiQuery)->sum('total_harga');

        // Hitung laba produk kedai: (harga_jual - modal - pelengkap) * qty
        $labaKedai = (int) (clone $detailQuery)
            ->whereExists(function($q) {
                $q->select(DB::raw(1))->from('users')
                  ->whereColumn('users.id', 'produks.penitip_id')
                  ->where('users.role', 'pemilik');
            })
            ->selectRaw('SUM((transaksi_details.harga_satuan - COALESCE(produks.modal_produk, 0) - COALESCE(produks.biaya_pelengkap, 0)) * transaksi_details.jumlah) as laba')
            ->value('laba') ?? 0;

        // Hitung laba konsinyasi: komisi * qty
        $labaKonsinyasi = (int) (clone $detailQuery)
            ->whereExists(function($q) {
                $q->select(DB::raw(1))->from('users')
                  ->whereColumn('users.id', 'produks.penitip_id')
                  ->where('users.role', 'penitip');
            })
            ->selectRaw('SUM(COALESCE(produks.komisi, 0) * transaksi_details.jumlah) as laba')
            ->value('laba') ?? 0;

        // Hitung ganti rugi barang hilang
        $gantiRugiQuery = \App\Models\ReturPenitip::where('hilang', '>', 0);
        if ($filterMode === 'hari') {
            $gantiRugiQuery->whereDate('created_at', $selectedDate);
        } else {
            $gantiRugiQuery->whereYear('created_at', $selectedYearValue)->whereMonth('created_at', $selectedMonthValue);
        }
        $totalGantiRugi = (int) $gantiRugiQuery->sum('ganti_rugi');

        // Laba bersih
        $labaBersih = $labaKedai + $labaKonsinyasi - $totalGantiRugi;

        // Detail produk terjual
        $detailProduk = DB::table('transaksi_details')
            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
            ->join('produks', 'produks.id', '=', 'transaksi_details.produk_id')
            ->join('users', 'users.id', '=', 'produks.penitip_id');

        if ($filterMode === 'hari') {
            $detailProduk->whereDate('transaksis.created_at', $selectedDate);
        } else {
            $detailProduk->whereYear('transaksis.created_at', $selectedYearValue)->whereMonth('transaksis.created_at', $selectedMonthValue);
        }

        $detailProduk = $detailProduk
            ->select(
                'produks.nama_produk',
                'users.role as pemilik_role',
                DB::raw('SUM(transaksi_details.jumlah) as total_qty'),
                DB::raw('SUM(transaksi_details.harga_satuan * transaksi_details.jumlah) as total_omzet'),
                DB::raw('CASE WHEN users.role = "pemilik" THEN SUM((transaksi_details.harga_satuan - COALESCE(produks.modal_produk, 0) - COALESCE(produks.biaya_pelengkap, 0)) * transaksi_details.jumlah) ELSE SUM(COALESCE(produks.komisi, 0) * transaksi_details.jumlah) END as total_laba')
            )
            ->groupBy('produks.id', 'produks.nama_produk', 'users.role')
            ->orderByDesc('total_laba')
            ->get();

        return view('pemilik.pemilik-keuangan', compact(
            'filterMode',
            'selectedDate',
            'selectedMonth',
            'omzetTotal',
            'labaKedai',
            'labaKonsinyasi',
            'totalGantiRugi',
            'labaBersih',
            'detailProduk'
        ));
    })->name('pemilik.keuangan');
});


// --- 4. ROUTE KHUSUS KASIR ---
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir/dashboard', function () {
        $today = date('Y-m-d');
        $omzetHariIni = Transaksi::whereDate('created_at', $today)->sum('total_harga');
        $transaksiHariIni = Transaksi::whereDate('created_at', $today)->count();
        return view('kasir.kasir-dashboard', compact('omzetHariIni', 'transaksiHariIni'));
    })->name('kasir.dashboard');

    Route::controller(App\Http\Controllers\Kasir\KasirController::class)->group(function () {
        Route::get('/kasir/transaksi', 'index')->name('kasir.transaksi.index');
        Route::post('/kasir/transaksi', 'store')->name('kasir.transaksi.store');
        Route::get('/kasir/laporan', 'laporan')->name('kasir.laporan.harian'); 
    });

    // STOK KEDAI (kasir bisa lihat & input)
    Route::get('/kasir/stok-kedai', [App\Http\Controllers\Kasir\KasirStokController::class, 'stokKedai'])->name('kasir.stok-kedai.index');
    Route::post('/kasir/stok-kedai', [App\Http\Controllers\Kasir\KasirStokController::class, 'storeStokKedai'])->name('kasir.stok-kedai.store');

    // STOK PENITIP (kasir bisa lihat, input & retur)
    Route::get('/kasir/stok-penitip', [App\Http\Controllers\Kasir\KasirStokController::class, 'stokPenitip'])->name('kasir.stok-penitip.index');
    Route::post('/kasir/stok-penitip', [App\Http\Controllers\Kasir\KasirStokController::class, 'storeStokPenitip'])->name('kasir.stok-penitip.store');
    Route::get('/kasir/stok-penitip/{stokPenitip}/retur-data', [App\Http\Controllers\Kasir\KasirStokController::class, 'getReturData'])->name('kasir.stok-penitip.retur-data');
    Route::post('/kasir/stok-penitip/{stokPenitip}/retur', [App\Http\Controllers\Kasir\KasirStokController::class, 'prosesRetur'])->name('kasir.stok-penitip.retur');

    // MENU KONSINYASI & PAYOUT KASIR
    Route::controller(App\Http\Controllers\Kasir\KasirKonsinyasiController::class)->group(function () {
        Route::get('/kasir/konsinyasi', 'index')->name('kasir.konsinyasi.index');
        Route::get('/kasir/payout/riwayat', 'riwayat')->name('kasir.payout.riwayat');
        Route::get('/kasir/payout/{payout}/bukti', 'bukti')->name('kasir.payout.bukti');
        Route::post('/kasir/konsinyasi/bayar/{id}', 'bayar')->name('kasir.payout.bayar');
    });
});

// --- 5. PROFILE MANAGEMENT ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';