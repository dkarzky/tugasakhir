<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'penitip_id',
        'nominal_payout',
        'tanggal_bayar',
        'bukti_pembayaran', // Tambah ini
        'catatan',
    ];

    // Relasi balik ke User (Penitip)
    public function penitip()
    {
        return $this->belongsTo(User::class, 'penitip_id');
    }
}