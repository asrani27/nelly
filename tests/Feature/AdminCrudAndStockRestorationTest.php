<?php

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('admin can create and update products', function () {
    $admin = User::where('username', 'admin')->first();
    $this->actingAs($admin);

    $kategori = Kategori::first();

    // Create product
    $res = $this->post('/admin/produk', [
        'id_kategori' => $kategori->id_kategori,
        'kode_produk' => 'PRD-TEST-99',
        'nama_produk' => 'Donat Speculoos Biscoff',
        'harga' => 8500,
        'stok' => 40,
        'berat_gram' => 95,
        'deskripsi' => 'Donat dengan selai lotus biscoff renyah.',
        'status' => 'aktif',
    ]);
    $res->assertRedirect(route('admin.produk.index'));

    $created = Produk::where('kode_produk', 'PRD-TEST-99')->first();
    expect($created)->not->toBeNull();
    expect((float) $created->harga)->toBe(8500.0);

    // Update product
    $this->put('/admin/produk/'.$created->id_produk, [
        'id_kategori' => $kategori->id_kategori,
        'kode_produk' => 'PRD-TEST-99',
        'nama_produk' => 'Donat Speculoos Biscoff Premium',
        'harga' => 9000,
        'stok' => 45,
        'berat_gram' => 100,
        'status' => 'aktif',
    ])->assertRedirect(route('admin.produk.index'));

    expect($created->fresh()->nama_produk)->toBe('Donat Speculoos Biscoff Premium');
});

test('canceling an order restores product stock', function () {
    $admin = User::where('username', 'admin')->first();
    $this->actingAs($admin);

    $produk = Produk::first();
    $currentStock = $produk->stok;

    // Create an active order with 3 units of this product
    $pesanan = Pesanan::create([
        'nomor_pesanan' => 'SR-TEST-CANCEL-01',
        'id_user' => 3,
        'id_wilayah' => 1,
        'total_harga_produk' => (float) $produk->harga * 3,
        'ongkir' => 10000,
        'total_bayar' => ((float) $produk->harga * 3) + 10000,
        'alamat_tujuan' => 'Jl. Ahmad Yani Banjarbaru',
        'telepon_penerima' => '08123456789',
        'status_pesanan' => 'diproses',
    ]);

    DetailPesanan::create([
        'id_pesanan' => $pesanan->id_pesanan,
        'id_produk' => $produk->id_produk,
        'harga_satuan' => $produk->harga,
        'jumlah' => 3,
        'subtotal' => (float) $produk->harga * 3,
    ]);

    // Admin cancels the order
    $this->post('/admin/pesanan/'.$pesanan->id_pesanan.'/status', [
        'status_pesanan' => 'dibatalkan',
    ])->assertSessionHas('success');

    // Stock should be incremented back by 3
    expect($produk->fresh()->stok)->toBe($currentStock + 3);
    expect($pesanan->fresh()->status_pesanan)->toBe('dibatalkan');
});
