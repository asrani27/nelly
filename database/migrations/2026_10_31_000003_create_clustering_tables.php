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
        Schema::create('clustering_analisis', function (Blueprint $table) {
            $table->increments('id_analisis');
            $table->dateTime('tanggal_proses')->useCurrent();
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->integer('jumlah_iterasi');
            $table->unsignedInteger('dibuat_oleh');

            $table->foreign('dibuat_oleh')->references('id_user')->on('users')->onDelete('cascade');
        });

        Schema::create('clustering_detail', function (Blueprint $table) {
            $table->increments('id_detail_cluster');
            $table->unsignedInteger('id_analisis');
            $table->unsignedInteger('id_produk');
            $table->integer('total_terjual');
            $table->integer('frekuensi_transaksi');
            $table->enum('cluster_kategori', ['Sangat Laku', 'Laku', 'Kurang Laku']);

            $table->foreign('id_analisis')->references('id_analisis')->on('clustering_analisis')->onDelete('cascade');
            $table->foreign('id_produk')->references('id_produk')->on('produk')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clustering_detail');
        Schema::dropIfExists('clustering_analisis');
    }
};
