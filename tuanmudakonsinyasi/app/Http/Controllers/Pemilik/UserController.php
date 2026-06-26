<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user dengan 2 tab: Staf Kedai (kasir) & Penitip
     */
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'staf');
        if (!in_array($tab, ['staf', 'penitip'])) {
            $tab = 'staf';
        }

        $stafUsers = User::where('role', 'kasir')
            ->where('id', '!=', Auth::id())
            ->latest()
            ->get();

        $penitipUsers = User::where('role', 'penitip')
            ->where('id', '!=', Auth::id())
            ->latest()
            ->get();

        return view('pemilik.kelola-user', compact('stafUsers', 'penitipUsers', 'tab'));
    }

    /**
     * Menyimpan user baru ke database
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Rules\Password::defaults()],
            'role' => ['required', 'in:kasir,penitip'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        $tab = $request->role === 'kasir' ? 'staf' : 'penitip';
        return redirect()->route('pemilik.users.index', ['tab' => $tab])
            ->with('success', 'User ' . $request->name . ' berhasil ditambahkan! 🚀');
    }

    /**
     * Memperbarui data user yang sudah ada
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:kasir,penitip'],
            'password' => ['nullable', Rules\Password::defaults()],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->no_hp = $request->no_hp;
        $user->alamat = $request->alamat;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        $tab = $user->role === 'kasir' ? 'staf' : 'penitip';
        return redirect()->route('pemilik.users.index', ['tab' => $tab])
            ->with('success', 'Data ' . $user->name . ' berhasil diperbarui! ✨');
    }

    /**
     * Menghapus user
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Tidak bisa hapus akun sendiri! 🛑');
        }

        $tab = $user->role === 'kasir' ? 'staf' : 'penitip';
        $user->delete();

        return redirect()->route('pemilik.users.index', ['tab' => $tab])
            ->with('success', 'User berhasil dihapus dari sistem. 👋');
    }
}
