<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('produks', function (Blueprint $table) {
            // Cek dulu apakah kolom sudah ada, jika belum baru buat
            if (!Schema::hasColumn('produks', 'harga_beli')) {
                $table->integer('harga_beli')->default(0)->after('harga');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('harga_beli');
        });
    }
};