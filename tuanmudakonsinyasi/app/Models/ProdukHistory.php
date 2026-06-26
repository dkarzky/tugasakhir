<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'produk_nama',
        'pemilik_nama',
        'aksi',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
