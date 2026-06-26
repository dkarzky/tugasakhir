<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk'); // Nama barangnya
            $table->integer('harga');       // Harga satuannya
                   
            
            /**
             * Relasi ke User:
             * Jika user_id adalah ID si Pemilik, maka itu Produk Warung.
             * Jika user_id adalah ID User lain, maka itu Produk Penitip.
             */
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};