<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stok_histories', function (Blueprint $table) {
            if (Schema::hasColumn('stok_histories', 'tipe')) {
                $table->dropColumn('tipe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stok_histories', function (Blueprint $table) {
            if (!Schema::hasColumn('stok_histories', 'tipe')) {
                $table->enum('tipe', ['masuk', 'keluar'])->after('jumlah');
            }
        });
    }
};
