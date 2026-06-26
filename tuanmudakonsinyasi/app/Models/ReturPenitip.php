<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturPenitip extends Model
{
    use HasFactory;

    protected $fillable = [
        'stok_penitip_id',
        'produk_id',
        'penitip_id',
        'stok_awal',
        'terjual',
        'diretur',
        'hilang',
        'harga_penitip',
        'ganti_rugi',
        'keterangan',
    ];

    public function stokPenitip()
    {
        return $this->belongsTo(StokPenitip::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function penitip()
    {
        return $this->belongsTo(User::class, 'penitip_id');
    }
}
