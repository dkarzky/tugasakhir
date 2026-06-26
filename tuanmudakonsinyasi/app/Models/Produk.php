<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',      // Harga Jual Akhir
        'modal_produk',
        'biaya_pelengkap',
        'harga_beli', // Modal / Setoran (BARU)
        'komisi',     // Laba Bersih (Hasil hitung otomatis)
        'user_id',
        'penitip_id',
    ];

    protected $casts = [
        'harga' => 'integer',
        'modal_produk' => 'integer',
        'biaya_pelengkap' => 'integer',
        'harga_beli' => 'integer',
        'komisi' => 'integer',
    ];

    // RELASI: Setiap produk milik satu User (Pemilik/Penitip)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penitip()
    {
        return $this->belongsTo(User::class, 'penitip_id');
    }

    public function stokHistories() {
        return $this->hasMany(StokHistory::class);
    }

    public function histories()
    {
        return $this->hasMany(ProdukHistory::class);
    }

    // Fungsi untuk menghitung stok real-time
    public function getTotalStokAttribute() {
        return $this->stokHistories()->sum('jumlah');
    }

    public function totalStok() {
        return $this->stokHistories()->sum('jumlah');
    }

    public function getTotalModalAttribute(): int
    {
        return ($this->modal_produk ?? 0) + ($this->biaya_pelengkap ?? 0);
    }
}