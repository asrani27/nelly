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
        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 100);
            $table->string('slug', 120)->unique();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->unsignedInteger('id_kategori');
            $table->string('kode_produk', 30)->unique();
            $table->string('nama_produk', 150);
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->decimal('berat_gram', 10, 2)->default(100.00);
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('restrict');
        });

        Schema::create('wilayah_pengiriman', function (Blueprint $table) {
            $table->increments('id_wilayah');
            $table->string('provinsi', 100);
            $table->string('kota_kabupaten', 100);
            $table->string('kecamatan', 100);
            $table->decimal('tarif_ongkir', 12, 2);
            $table->string('estimasi_hari', 50)->nullable();
        });

        Schema::create('bank_toko', function (Blueprint $table) {
            $table->increments('id_bank');
            $table->string('nama_bank', 100);
            $table->string('no_rekening', 50);
            $table->string('atas_nama', 150);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_toko');
        Schema::dropIfExists('wilayah_pengiriman');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
    }
};
