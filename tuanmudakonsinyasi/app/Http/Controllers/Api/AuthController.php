<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required', // Nama HP (misal: Samsung A54)
        ]);

        $user = User::where('email', $request->email)->first();

        // Cek User & Password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password salah, Boss!',
            ], 401);
        }

        // Cek Role (Hanya Penitip yang boleh masuk ke App Android)
        if ($user->role !== 'penitip') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak! Ini aplikasi khusus Penitip.',
            ], 403);
        }

        // Hapus token lama supaya tidak menumpuk (Opsional)
        $user->tokens()->delete();

        // Buat Token Baru
        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil!',
            'data' => [
                'user' => $user,
                'token' => $token,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Token berhasil dihapus, Logout sukses!',
        ]);
    }
}