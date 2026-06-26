<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokPenitip extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'penitip_id',
        'jumlah',
        'tanggal_kadaluarsa',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function penitip()
    {
        return $this->belongsTo(User::class, 'penitip_id');
    }
}
