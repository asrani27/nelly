<?php

use App\Models\BankToko;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\KMeansClusteringService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('customer can upload payment proof and admin can approve it', function () {
    Storage::fake('public');

    $pelanggan = User::where('username', 'pelanggan')->first();
    $pesanan = Pesanan::where('id_user', $pelanggan->id_user)
        ->where('status_pesanan', 'pending')
        ->first();

    if (! $pesanan) {
        $pesanan = Pesanan::create([
            'nomor_pesanan' => 'SR-20261031-9999',
            'id_user' => $pelanggan->id_user,
            'id_wilayah' => 1,
            'total_harga_produk' => 50000,
            'ongkir' => 10000,
            'total_bayar' => 60000,
            'alamat_tujuan' => 'Alamat test',
            'telepon_penerima' => '0812345678',
            'status_pesanan' => 'pending',
        ]);
    }

    $bank = BankToko::first();
    $file = UploadedFile::fake()->image('bukti_transfer.jpg', 600, 800);

    // Customer uploads proof
    $this->actingAs($pelanggan);
    $this->post('/pesanan/'.$pesanan->nomor_pesanan.'/konfirmasi', [
        'id_bank' => $bank->id_bank,
        'nama_pengirim' => 'Rina Agustina',
        'bank_asal' => 'BCA Mobile',
        'jumlah_transfer' => 60000,
        'tgl_transfer' => now()->toDateTimeString(),
        'bukti_transfer' => $file,
    ])->assertSessionHas('success');

    expect($pesanan->fresh()->status_pesanan)->toBe('menunggu_verifikasi');

    // Admin approves payment
    $admin = User::where('username', 'admin')->first();
    $this->actingAs($admin);

    $konfirmasi = $pesanan->fresh()->konfirmasiPembayaran;
    $this->post('/admin/verifikasi-pembayaran/'.$konfirmasi->id_konfirmasi, [
        'status_verifikasi' => 'valid',
        'catatan_admin' => 'Dana transfer valid masuk mutasi.',
    ])->assertSessionHas('success');

    expect($pesanan->fresh()->status_pesanan)->toBe('diproses');
    expect($konfirmasi->fresh()->status_verifikasi)->toBe('valid');
});

test('kmeans clustering service calculates 3 distinct clusters', function () {
    $manager = User::where('username', 'manager')->first();
    $service = app(KMeansClusteringService::class);

    $result = $service->cluster(
        now()->subDays(60)->toDateString(),
        now()->toDateString(),
        $manager->id_user
    );

    expect($result['iterations'])->toBeGreaterThan(0);
    expect($result['dataset'])->not->toBeEmpty();
    expect($result['centroids'])->toHaveCount(3);

    $categories = array_unique(array_column($result['dataset'], 'cluster_label'));
    expect($categories)->toContain('Sangat Laku');
});

test('manager can access dashboard, clustering, and export reports', function () {
    $manager = User::where('username', 'manager')->first();
    $this->actingAs($manager);

    $this->get('/manager/dashboard')->assertStatus(200)->assertSee('Omset');
    $this->get('/manager/clustering')->assertStatus(200)->assertSee('K-Means');

    // Test reports
    $this->get('/manager/laporan/penjualan')->assertStatus(200)->assertSee('Laporan Penjualan');
    $this->get('/manager/laporan/pemesanan')->assertStatus(200)->assertSee('Laporan Pemesanan');
    $this->get('/manager/laporan/stok-klaster')->assertStatus(200)->assertSee('Laporan Stok');
    $this->get('/manager/laporan/pelanggan')->assertStatus(200)->assertSee('Laporan Pelanggan');

    // Test CSV exports
    $csvRes = $this->get('/manager/laporan/penjualan?export=csv');
    $csvRes->assertStatus(200);
    expect($csvRes->headers->get('content-type'))->toContain('text/csv');
});

test('manager dashboard calculates today and monthly revenue from paid and completed orders', function () {
    Pesanan::query()->delete();

    $pelanggan = User::where('username', 'pelanggan')->first();
    $now = now();

    // Paid orders today (diproses + dikirim) and completed order from last month updated today
    Pesanan::create([
        'nomor_pesanan' => 'SR-TEST-TODAY-1',
        'id_user' => $pelanggan->id_user,
        'id_wilayah' => 1,
        'tgl_pesanan' => $now,
        'total_harga_produk' => 40000,
        'ongkir' => 10000,
        'total_bayar' => 50000,
        'alamat_tujuan' => 'Banjarbaru',
        'telepon_penerima' => '081234567890',
        'status_pesanan' => 'diproses',
    ]);

    Pesanan::create([
        'nomor_pesanan' => 'SR-TEST-TODAY-2',
        'id_user' => $pelanggan->id_user,
        'id_wilayah' => 1,
        'tgl_pesanan' => $now,
        'total_harga_produk' => 65000,
        'ongkir' => 10000,
        'total_bayar' => 75000,
        'alamat_tujuan' => 'Banjarbaru',
        'telepon_penerima' => '081234567890',
        'status_pesanan' => 'dikirim',
    ]);

    Pesanan::create([
        'nomor_pesanan' => 'SR-TEST-PREV-COMPLETED-TODAY',
        'id_user' => $pelanggan->id_user,
        'id_wilayah' => 1,
        'tgl_pesanan' => $now->copy()->subMonth(),
        'total_harga_produk' => 90000,
        'ongkir' => 10000,
        'total_bayar' => 100000,
        'alamat_tujuan' => 'Banjarbaru',
        'telepon_penerima' => '081234567890',
        'status_pesanan' => 'selesai',
        'updated_at' => $now,
    ]);

    // Unpaid / canceled orders today must NOT be counted
    Pesanan::create([
        'nomor_pesanan' => 'SR-TEST-PENDING',
        'id_user' => $pelanggan->id_user,
        'id_wilayah' => 1,
        'tgl_pesanan' => $now,
        'total_harga_produk' => 20000,
        'ongkir' => 10000,
        'total_bayar' => 30000,
        'alamat_tujuan' => 'Banjarbaru',
        'telepon_penerima' => '081234567890',
        'status_pesanan' => 'pending',
    ]);

    Pesanan::create([
        'nomor_pesanan' => 'SR-TEST-CANCELED',
        'id_user' => $pelanggan->id_user,
        'id_wilayah' => 1,
        'tgl_pesanan' => $now,
        'total_harga_produk' => 20000,
        'ongkir' => 10000,
        'total_bayar' => 30000,
        'alamat_tujuan' => 'Banjarbaru',
        'telepon_penerima' => '081234567890',
        'status_pesanan' => 'dibatalkan',
    ]);

    $manager = User::where('username', 'manager')->first();
    $this->actingAs($manager);

    $response = $this->get('/manager/dashboard');

    $response->assertStatus(200);
    $response->assertViewHas('omsetHariIni', 225000.0);
    $response->assertViewHas('omsetBulanIni', 225000.0);
    $response->assertViewHas('totalOmset', 225000.0);
    $response->assertSee('Rp 225.000');
});
