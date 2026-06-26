<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.()
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            // Komisi default 0 (untuk produk warung sendiri)
            $table->integer('komisi')->default(0)->after('harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('komisi');
        });
    }
};
