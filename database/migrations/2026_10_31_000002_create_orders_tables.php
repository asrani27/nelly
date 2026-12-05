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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->string('nomor_pesanan', 50)->unique();
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_wilayah')->nullable();
            $table->dateTime('tgl_pesanan')->useCurrent();
            $table->decimal('total_harga_produk', 12, 2);
            $table->decimal('ongkir', 12, 2)->default(0.00);
            $table->decimal('total_bayar', 12, 2);
            $table->text('alamat_tujuan');
            $table->string('telepon_penerima', 20);
            $table->text('catatan_pesanan')->nullable();
            $table->string('nomor_resi', 100)->nullable();
            $table->text('catatan_kurir')->nullable();
            $table->enum('status_pesanan', [
                'pending',
                'menunggu_verifikasi',
                'diproses',
                'dikirim',
                'selesai',
                'dibatalkan',
            ])->default('pending');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('restrict');
            $table->foreign('id_wilayah')->references('id_wilayah')->on('wilayah_pengiriman')->onDelete('set null');
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_produk');
            $table->decimal('harga_satuan', 12, 2);
            $table->integer('jumlah');
            $table->decimal('subtotal', 12, 2);

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
            $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('restrict');
        });

        Schema::create('konfirmasi_pembayaran', function (Blueprint $table) {
            $table->increments('id_konfirmasi');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->unsignedInteger('id_bank');
            $table->string('nama_pengirim', 150);
            $table->string('bank_asal', 100);
            $table->decimal('jumlah_transfer', 12, 2);
            $table->string('bukti_transfer', 255);
            $table->dateTime('tgl_transfer');
            $table->enum('status_verifikasi', ['menunggu', 'valid', 'tidak_valid'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
            $table->foreign('id_bank')->references('id_bank')->on('bank_toko')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konfirmasi_pembayaran');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
