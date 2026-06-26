<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Bersihkan & Siapkan tabel 'produks'
        Schema::table('produks', function (Blueprint $table) {
            if (Schema::hasColumn('produks', 'penitip_id')) {
                $table->dropForeign(['penitip_id']); 
                $table->dropColumn('penitip_id');
            }
        });

        Schema::table('produks', function (Blueprint $table) {
            $table->foreignId('penitip_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
        });

        // 2. Buat tabel 'payouts' dengan struktur YANG BENAR
        Schema::dropIfExists('payouts');
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penitip_id')->constrained('users');
            $table->double('nominal_payout');
            $table->string('bukti_pembayaran')->nullable(); // Hanya satu kolom bukti
            $table->text('catatan')->nullable();            // Untuk keterangan tambahan
            $table->timestamp('tanggal_bayar')->nullable(); // FIX: Tambahkan kolom ini agar tidak error
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('payouts');
        Schema::table('produks', function (Blueprint $table) {
            $table->dropForeign(['penitip_id']);
            $table->dropColumn(['penitip_id']);
        });
    }
};