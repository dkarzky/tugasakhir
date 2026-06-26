<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (!Schema::hasColumn('produks', 'modal_produk')) {
                $table->integer('modal_produk')->default(0)->after('harga_beli');
            }

            if (!Schema::hasColumn('produks', 'biaya_pelengkap')) {
                $table->integer('biaya_pelengkap')->default(0)->after('modal_produk');
            }
        });

        DB::table('produks')
            ->where('modal_produk', 0)
            ->update([
                'modal_produk' => DB::raw('harga_beli'),
                'biaya_pelengkap' => DB::raw('COALESCE(biaya_pelengkap, 0)'),
            ]);
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (Schema::hasColumn('produks', 'biaya_pelengkap')) {
                $table->dropColumn('biaya_pelengkap');
            }

            if (Schema::hasColumn('produks', 'modal_produk')) {
                $table->dropColumn('modal_produk');
            }
        });
    }
};
