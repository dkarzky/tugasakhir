<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->nullable()->constrained('produks')->nullOnDelete();
            $table->string('produk_nama');
            $table->string('pemilik_nama');
            $table->enum('aksi', ['ditambah', 'diubah', 'dihapus']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_histories');
    }
};
