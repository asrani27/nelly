<?php

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\WilayahPengiriman;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guest can view home, catalog, and product details', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('SARI RASA');

    $response = $this->get('/katalog');
    $response->assertStatus(200);
    $response->assertSee('Katalog Kue & Donat');

    $produk = Produk::first();
    $response = $this->get('/produk/'.$produk->id_produk);
    $response->assertStatus(200);
    $response->assertSee($produk->nama_produk);
});

test('user authentication and role redirection work properly', function () {
    $res = $this->post('/login', [
        'login' => 'pelanggan',
        'password' => 'password',
    ]);
    $res->assertRedirect(route('home'));

    $this->post('/logout');
    $res = $this->post('/login', [
        'login' => 'admin',
        'password' => 'password',
    ]);
    $res->assertRedirect(route('admin.dashboard'));

    $this->post('/logout');
    $res = $this->post('/login', [
        'login' => 'manager',
        'password' => 'password',
    ]);
    $res->assertRedirect(route('manager.dashboard'));
});

test('role middleware protects admin and manager areas from customer', function () {
    $pelanggan = User::where('username', 'pelanggan')->first();
    $this->actingAs($pelanggan);

    $this->get('/admin/dashboard')->assertStatus(403);
    $this->get('/manager/dashboard')->assertStatus(403);
});

test('customer can add item to cart, checkout and reduce stock', function () {
    $pelanggan = User::where('username', 'pelanggan')->first();
    $produk = Produk::where('stok', '>', 5)->first();
    $initialStock = $produk->stok;

    // Add to cart
    $res = $this->post('/keranjang/tambah', [
        'id_produk' => $produk->id_produk,
        'jumlah' => 2,
    ]);
    $res->assertSessionHas('cart');

    // Checkout
    $this->actingAs($pelanggan);
    $wilayah = WilayahPengiriman::first();

    $res = $this->post('/checkout', [
        'id_wilayah' => $wilayah->id_wilayah,
        'telepon_penerima' => '085299887766',
        'alamat_tujuan' => 'Jl. Golf No. 10 Landasan Ulin Utara',
        'catatan_pesanan' => 'Kemasan aman.',
    ]);

    expect($produk->fresh()->stok)->toBe($initialStock - 2);

    $pesanan = Pesanan::latest('id_pesanan')->first();
    expect($pesanan->status_pesanan)->toBe('pending');
    expect($pesanan->nomor_pesanan)->toContain('SR-');
    $res->assertRedirect(route('pesanan.detail', $pesanan->nomor_pesanan));
});
