<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retur_penitips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stok_penitip_id')->constrained('stok_penitips')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            $table->foreignId('penitip_id')->constrained('users')->cascadeOnDelete();
            $table->integer('stok_awal');           // Jumlah yang dititipkan
            $table->integer('terjual');             // Jumlah yang laku terjual
            $table->integer('diretur');             // Jumlah yang dikembalikan ke penitip
            $table->integer('hilang')->default(0);  // Selisih (hilang)
            $table->integer('harga_penitip');       // Harga per item (untuk hitung ganti rugi)
            $table->integer('ganti_rugi')->default(0); // Total ganti rugi = hilang * harga_penitip
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retur_penitips');
    }
};
