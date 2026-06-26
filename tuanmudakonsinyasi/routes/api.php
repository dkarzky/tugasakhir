<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PenitipController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    
    // Profil User
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    });

    // Dashboard & Payout Penitip
    Route::prefix('penitip')->group(function () {
        Route::get('/akun', [PenitipController::class, 'akun']);
        Route::patch('/akun', [PenitipController::class, 'updateAkun']);
        Route::get('/dashboard', [PenitipController::class, 'index']);
        
        // Sesuaikan nama route-nya menjadi payout agar sinkron dengan Screen
        Route::get('/payout', [PenitipController::class, 'payout']); 
        
        Route::get('/riwayat-produk', [PenitipController::class, 'riwayatProduk']);
    });

    Route::post('/logout', [AuthController::class, 'logout']);
});