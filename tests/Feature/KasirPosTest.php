<?php

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function createKasirTestUser(string $roleName, string $suffix = '1'): User
{
    $role = Role::firstOrCreate(['nama_role' => $roleName]);

    return User::create([
        'id_role' => $role->id_role,
        'nama_lengkap' => 'KasirTest '.ucfirst($roleName).' '.$suffix,
        'email' => $roleName.'_'.$suffix.'_pos@sarirasa.com',
        'username' => $roleName.'_'.$suffix.'_pos',
        'telepon' => '0812-3456-7890',
        'password' => Hash::make('password'),
    ]);
}

function createKasirTestProduct(array $overrides = []): Produk
{
    $kategori = Kategori::firstOrCreate(
        ['slug' => 'donat-klasik-glazed'],
        ['nama_kategori' => 'Donat Klasik & Glazed']
    );

    return Produk::create(array_merge([
        'id_kategori' => $kategori->id_kategori,
        'kode_produk' => 'DNT-'.fake()->unique()->numerify('####'),
        'nama_produk' => 'Donat Coklat Lumer',
        'harga' => 7000,
        'stok' => 20,
        'berat_gram' => 85,
        'status' => 'aktif',
    ], $overrides));
}

describe('index', function () {
    it('redirects unauthenticated visitors to the login page', function () {
        $response = $this->get(route('admin.kasir.index'));

        $response->assertRedirect(route('login'));
    });

    it('forbids non-admin roles from accessing the POS cashier page', function (string $roleName) {
        $user = createKasirTestUser($roleName);

        $response = $this->actingAs($user)->get(route('admin.kasir.index'));

        $response->assertForbidden();
    })->with([
        'manager role' => 'manager',
        'customer role' => 'pelanggan',
    ]);

    it('renders active products and hides inactive products on the POS catalog', function () {
        $admin = createKasirTestUser('admin');
        $activeProduct = createKasirTestProduct(['nama_produk' => 'Donat Tiramisu Aktif']);
        $inactiveProduct = createKasirTestProduct([
            'nama_produk' => 'Donat Nonaktif',
            'status' => 'nonaktif',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.kasir.index'));

        $response->assertOk()
            ->assertSee($activeProduct->nama_produk)
            ->assertDontSee($inactiveProduct->nama_produk);
    });
});

describe('store', function () {
    it('completes a walk-in cash transaction, calculates change, decrements stock, and redirects to the receipt', function () {
        $admin = createKasirTestUser('admin');
        $donat = createKasirTestProduct(['harga' => 7000, 'stok' => 20]);
        $brownies = createKasirTestProduct([
            'nama_produk' => 'Brownies Panggang',
            'harga' => 15000,
            'stok' => 10,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.kasir.store'), [
            'items' => [
                ['id_produk' => $donat->id_produk, 'jumlah' => 2],
                ['id_produk' => $brownies->id_produk, 'jumlah' => 1],
            ],
            'nama_pembeli' => '',
            'metode_pembayaran' => 'tunai',
            'uang_diterima' => 50000,
            'catatan_pesanan' => 'Kotak isi campur',
        ]);

        $pesanan = Pesanan::firstOrFail();

        $response->assertRedirect(route('admin.kasir.struk', $pesanan->id_pesanan))
            ->assertSessionHas('success');
        expect($pesanan->nomor_pesanan)->toStartWith('POS-'.now()->format('Ymd').'-');
        expect($pesanan->jenis_transaksi)->toBe('offline');
        expect($pesanan->status_pesanan)->toBe('selesai');
        expect($pesanan->id_user)->toBeNull();
        expect($pesanan->nama_pembeli)->toBe('Pelanggan Umum');
        expect((float) $pesanan->total_bayar)->toBe(29000.0);
        expect((float) $pesanan->ongkir)->toBe(0.0);
        expect((float) $pesanan->uang_diterima)->toBe(50000.0);
        expect((float) $pesanan->kembalian)->toBe(21000.0);
        expect($donat->fresh()->stok)->toBe(18);
        expect($brownies->fresh()->stok)->toBe(9);
        $this->assertDatabaseCount('detail_pesanan', 2);
    });

    it('associates an offline QRIS transaction with a registered customer and integrates with manager sales reports', function () {
        $admin = createKasirTestUser('admin');
        $manager = createKasirTestUser('manager');
        $pelanggan = createKasirTestUser('pelanggan');
        $produk = createKasirTestProduct(['harga' => 12000, 'stok' => 15]);

        $this->actingAs($admin)->post(route('admin.kasir.store'), [
            'items' => [
                ['id_produk' => $produk->id_produk, 'jumlah' => 3],
            ],
            'id_user' => $pelanggan->id_user,
            'metode_pembayaran' => 'qris',
            'uang_diterima' => 0,
        ])->assertSessionHas('success');

        $pesanan = Pesanan::firstOrFail();
        expect($pesanan->id_user)->toBe($pelanggan->id_user);
        expect((float) $pesanan->total_bayar)->toBe(36000.0);
        expect((float) $pesanan->uang_diterima)->toBe(36000.0);
        expect((float) $pesanan->kembalian)->toBe(0.0);

        $reportResponse = $this->actingAs($manager)->get(route('manager.laporan.penjualan', [
            'jenis' => 'offline',
            'status' => 'selesai',
        ]));

        $reportResponse->assertOk()
            ->assertSee($pesanan->nomor_pesanan)
            ->assertViewHas('summary', fn (array $summary): bool => $summary['total_omset'] === 36000.0);
    });

    it('rejects a cash transaction when paid amount is less than total bill and preserves stock', function () {
        $admin = createKasirTestUser('admin');
        $produk = createKasirTestProduct(['harga' => 10000, 'stok' => 10]);

        $response = $this->actingAs($admin)
            ->from(route('admin.kasir.index'))
            ->post(route('admin.kasir.store'), [
                'items' => [
                    ['id_produk' => $produk->id_produk, 'jumlah' => 2],
                ],
                'metode_pembayaran' => 'tunai',
                'uang_diterima' => 15000,
            ]);

        $response->assertRedirect(route('admin.kasir.index'))
            ->assertSessionHasErrors([
                'uang_diterima' => 'Nominal uang diterima kurang dari total tagihan (Rp 20.000).',
            ]);
        $this->assertDatabaseCount('pesanan', 0);
        expect($produk->fresh()->stok)->toBe(10);
    });

    it('rejects a transaction when requested quantity exceeds available stock', function () {
        $admin = createKasirTestUser('admin');
        $produk = createKasirTestProduct([
            'nama_produk' => 'Tart Coklat Mini',
            'harga' => 25000,
            'stok' => 3,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.kasir.index'))
            ->post(route('admin.kasir.store'), [
                'items' => [
                    ['id_produk' => $produk->id_produk, 'jumlah' => 5],
                ],
                'metode_pembayaran' => 'qris',
            ]);

        $response->assertRedirect(route('admin.kasir.index'))
            ->assertSessionHasErrors([
                'items' => 'Stok Tart Coklat Mini tidak mencukupi (tersedia: 3 pcs).',
            ]);
        $this->assertDatabaseCount('pesanan', 0);
        expect($produk->fresh()->stok)->toBe(3);
    });

    it('rejects an empty items payload with a required validation message', function () {
        $admin = createKasirTestUser('admin');

        $response = $this->actingAs($admin)
            ->from(route('admin.kasir.index'))
            ->post(route('admin.kasir.store'), [
                'items' => [],
                'metode_pembayaran' => 'tunai',
            ]);

        $response->assertRedirect(route('admin.kasir.index'))
            ->assertSessionHasErrors([
                'items' => 'The items field is required.',
            ]);
        $this->assertDatabaseCount('pesanan', 0);
    });

    it('rejects attaching a non-customer user account as the buyer', function () {
        $admin = createKasirTestUser('admin');
        $manager = createKasirTestUser('manager');
        Role::firstOrCreate(['nama_role' => 'pelanggan']);
        $produk = createKasirTestProduct(['harga' => 8000, 'stok' => 10]);

        $response = $this->actingAs($admin)
            ->from(route('admin.kasir.index'))
            ->post(route('admin.kasir.store'), [
                'items' => [
                    ['id_produk' => $produk->id_produk, 'jumlah' => 1],
                ],
                'id_user' => $manager->id_user,
                'metode_pembayaran' => 'qris',
            ]);

        $response->assertRedirect(route('admin.kasir.index'))
            ->assertSessionHasErrors([
                'id_user' => 'The selected id user is invalid.',
            ]);
        $this->assertDatabaseCount('pesanan', 0);
    });
});

describe('struk', function () {
    it('renders the printable POS receipt with itemized details and change', function () {
        $admin = createKasirTestUser('admin');
        $produk = createKasirTestProduct([
            'nama_produk' => 'Donat Keju Spesial',
            'harga' => 8500,
            'stok' => 12,
        ]);

        $this->actingAs($admin)->post(route('admin.kasir.store'), [
            'items' => [
                ['id_produk' => $produk->id_produk, 'jumlah' => 2],
            ],
            'nama_pembeli' => 'Ibu Ratna',
            'metode_pembayaran' => 'tunai',
            'uang_diterima' => 20000,
        ]);

        $pesanan = Pesanan::firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.kasir.struk', $pesanan->id_pesanan));

        $response->assertOk()
            ->assertSee($pesanan->nomor_pesanan)
            ->assertSee('Ibu Ratna')
            ->assertSee('Donat Keju Spesial')
            ->assertSee('Rp 17.000')
            ->assertSee('Rp 3.000');
    });

    it('returns 404 when requesting a POS receipt for an online order', function () {
        $admin = createKasirTestUser('admin');
        $pelanggan = createKasirTestUser('pelanggan');
        $onlineOrder = Pesanan::create([
            'nomor_pesanan' => 'SR-20261209-0001',
            'jenis_transaksi' => 'online',
            'id_user' => $pelanggan->id_user,
            'total_harga_produk' => 20000,
            'ongkir' => 10000,
            'total_bayar' => 30000,
            'alamat_tujuan' => 'Banjarbaru',
            'telepon_penerima' => '081234567890',
            'status_pesanan' => 'selesai',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.kasir.struk', $onlineOrder->id_pesanan));

        $response->assertNotFound();
    });

    it('escapes HTML characters in buyer name and notes on the receipt', function () {
        $admin = createKasirTestUser('admin');
        $produk = createKasirTestProduct(['harga' => 5000, 'stok' => 5]);

        $this->actingAs($admin)->post(route('admin.kasir.store'), [
            'items' => [
                ['id_produk' => $produk->id_produk, 'jumlah' => 1],
            ],
            'nama_pembeli' => '<script>alert("xss")</script>',
            'catatan_pesanan' => '<img src=x onerror=alert(1)>',
            'metode_pembayaran' => 'qris',
        ]);

        $pesanan = Pesanan::firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.kasir.struk', $pesanan->id_pesanan));

        $response->assertOk()
            ->assertSee('<script>alert("xss")</script>')
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    });
});
