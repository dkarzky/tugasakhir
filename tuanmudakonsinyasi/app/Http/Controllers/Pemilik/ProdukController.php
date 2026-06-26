<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProdukHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'kedai');
        if (!in_array($tab, ['kedai', 'penitip'])) {
            $tab = 'kedai';
        }

        $produkKedai = Produk::with(['user', 'penitip'])
            ->whereHas('penitip', fn($q) => $q->where('role', 'pemilik'))
            ->orWhereNull('penitip_id')
            ->latest()->get();

        $produkPenitip = Produk::with(['user', 'penitip'])
            ->whereHas('penitip', fn($q) => $q->where('role', 'penitip'))
            ->latest()->get();

        $vendors = User::where('role', 'penitip')->orderBy('name')->get();
        return view('pemilik.kelola-produk', compact('produkKedai', 'produkPenitip', 'vendors', 'tab'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'user_id'     => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->whereIn('role', ['pemilik', 'penitip'])),
            ],
        ]);

        $pemilikProduk = User::findOrFail($request->user_id);
        $isProdukPenitip = $pemilikProduk->role === 'penitip';

        if ($isProdukPenitip) {
            $request->validate([
                'harga_penitip' => 'required|numeric|min:0',
                'komisi_input' => 'required|numeric|min:0',
            ]);

            $hargaBeli = (int) $request->harga_penitip;
            $modalProduk = 0;
            $biayaPelengkap = 0;
            $komisi = (int) $request->komisi_input;
            $hargaJual = $hargaBeli + $komisi;
        } else {
            $request->validate([
                'harga' => 'required|numeric|min:0',
                'modal_produk' => 'required|numeric|min:0',
                'biaya_pelengkap' => 'required|numeric|min:0',
            ]);

            $modalProduk = (int) $request->modal_produk;
            $biayaPelengkap = (int) $request->biaya_pelengkap;
            $hargaBeli = $modalProduk + $biayaPelengkap;
            $hargaJual = (int) $request->harga;
            $komisi = 0;
        }

        $produk = Produk::create([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori ?? 'lainnya',
            'harga'       => $hargaJual,
            'modal_produk' => $modalProduk,
            'biaya_pelengkap' => $biayaPelengkap,
            'harga_beli'  => $hargaBeli,
            'komisi'      => $komisi, 
            'user_id'     => $request->user_id,   // Isi kolom user_id
            'penitip_id'  => $request->user_id,   // DUPLIKASI: Isi juga kolom penitip_id agar tidak NULL
        ]);

        ProdukHistory::updateOrCreate(
            ['produk_id' => $produk->id],
            [
                'produk_nama' => $produk->nama_produk,
                'pemilik_nama' => $pemilikProduk->name,
                'aksi' => 'ditambah',
            ]
        );

        return redirect()->back()->with('success', 'Produk Berhasil Ditambah! 📦');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'user_id'     => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->whereIn('role', ['pemilik', 'penitip'])),
            ],
        ]);

        $pemilikProduk = User::findOrFail($request->user_id);
        $isProdukPenitip = $pemilikProduk->role === 'penitip';

        if ($isProdukPenitip) {
            $request->validate([
                'harga_penitip' => 'required|numeric|min:0',
                'komisi_input' => 'required|numeric|min:0',
            ]);

            $hargaBeli = (int) $request->harga_penitip;
            $modalProduk = 0;
            $biayaPelengkap = 0;
            $komisi = (int) $request->komisi_input;
            $hargaJual = $hargaBeli + $komisi;
        } else {
            $request->validate([
                'harga' => 'required|numeric|min:0',
                'modal_produk' => 'required|numeric|min:0',
                'biaya_pelengkap' => 'required|numeric|min:0',
            ]);

            $modalProduk = (int) $request->modal_produk;
            $biayaPelengkap = (int) $request->biaya_pelengkap;
            $hargaBeli = $modalProduk + $biayaPelengkap;
            $hargaJual = (int) $request->harga;
            $komisi = 0;
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori ?? $produk->kategori,
            'harga'       => $hargaJual,
            'modal_produk' => $modalProduk,
            'biaya_pelengkap' => $biayaPelengkap,
            'harga_beli'  => $hargaBeli,
            'komisi'      => $komisi,
            'user_id'     => $request->user_id,   // Update user_id
            'penitip_id'  => $request->user_id,   // Update penitip_id juga
        ]);

        ProdukHistory::updateOrCreate(
            ['produk_id' => $produk->id],
            [
                'produk_nama' => $produk->nama_produk,
                'pemilik_nama' => $pemilikProduk->name,
                'aksi' => 'diubah',
            ]
        );

        return redirect()->back()->with('success', 'Produk berhasil diperbarui! ✨');
    }

    public function destroy(Produk $produk)
    {
        ProdukHistory::updateOrCreate(
            ['produk_id' => $produk->id],
            [
                'produk_nama' => $produk->nama_produk,
                'pemilik_nama' => $produk->user->name ?? '-',
                'aksi' => 'dihapus',
            ]
        );
        $produk->delete();
        return redirect()->back()->with('success', 'Produk dihapus! 🗑️');
    }

    public function laporan(Request $request)
    {
        $produkTanpaLog = Produk::whereDoesntHave('histories')
            ->with('user')
            ->get(['id', 'nama_produk', 'user_id', 'created_at']);

        if ($produkTanpaLog->isNotEmpty()) {
            $rows = $produkTanpaLog->map(function ($produk) {
                return [
                    'produk_id' => $produk->id,
                    'produk_nama' => $produk->nama_produk,
                    'pemilik_nama' => $produk->user->name ?? '-',
                    'aksi' => 'ditambah',
                    'created_at' => $produk->created_at ?? now(),
                    'updated_at' => now(),
                ];
            })->all();

            DB::table('produk_histories')->insert($rows);
        }

        $query = ProdukHistory::latest('updated_at');

        $filterType = $request->query('filter_type', 'hari');
        $tanggal = $request->query('tanggal');
        $bulan = $request->query('bulan');

        if ($filterType === 'hari' && !empty($tanggal)) {
            $query->whereDate('created_at', $tanggal);
        }

        if ($filterType === 'bulan' && !empty($bulan)) {
            $parsedBulan = \Carbon\Carbon::createFromFormat('Y-m', $bulan);
            $query->whereYear('created_at', $parsedBulan->year)
                ->whereMonth('created_at', $parsedBulan->month);
        }

        $totalAktivitas = (clone $query)->count();
        $riwayatProduk = $query->paginate(20)->withQueryString();

        return view('pemilik.pemilik-laporanproduk', compact(
            'riwayatProduk',
            'filterType',
            'tanggal',
            'bulan',
            'totalAktivitas'
        ));
    }
}