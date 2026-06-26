<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stok_histories', function (Blueprint $table) {
            $table->dropForeign(['produk_id']);
            $table->foreignId('produk_id')->nullable()->change();
            $table->foreign('produk_id')->references('id')->on('produks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stok_histories', function (Blueprint $table) {
            $table->dropForeign(['produk_id']);
            $table->foreignId('produk_id')->nullable(false)->change();
            $table->foreign('produk_id')->references('id')->on('produks')->cascadeOnDelete();
        });
    }
};
