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
        Schema::table('pesanan', function (Blueprint $table) {
            $table->unsignedInteger('id_user')->nullable()->change();
            $table->string('jenis_transaksi', 20)->default('online')->after('nomor_pesanan');
            $table->string('nama_pembeli', 150)->nullable()->after('id_user');
            $table->string('metode_pembayaran', 30)->default('transfer')->after('total_bayar');
            $table->decimal('uang_diterima', 12, 2)->nullable()->after('metode_pembayaran');
            $table->decimal('kembalian', 12, 2)->nullable()->after('uang_diterima');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_transaksi',
                'nama_pembeli',
                'metode_pembayaran',
                'uang_diterima',
                'kembalian',
            ]);
        });
    }
};
