<?php

use App\Models\Pegawai;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function createPegawaiCrudUser(string $roleName): User
{
    $role = Role::firstOrCreate(['nama_role' => $roleName]);

    return User::create([
        'id_role' => $role->id_role,
        'nama_lengkap' => 'CRUD '.ucfirst($roleName),
        'email' => $roleName.'_crud@sarirasa.com',
        'username' => $roleName.'_crud',
        'password' => Hash::make('password'),
    ]);
}

describe('index', function () {
    it('redirects unauthenticated visitors to the login page', function () {
        $response = $this->get(route('manager.pegawai.index'));

        $response->assertRedirect(route('login'));
    });

    it('forbids non-manager roles from accessing employee management', function (string $roleName) {
        $user = createPegawaiCrudUser($roleName);

        $response = $this->actingAs($user)->get(route('manager.pegawai.index'));

        $response->assertForbidden();
    })->with([
        'admin role' => 'admin',
        'customer role' => 'pelanggan',
    ]);

    it('filters employees by search keyword and status and suggests the next employee code', function () {
        $manager = createPegawaiCrudUser('manager');
        $matching = Pegawai::factory()->create([
            'kode_pegawai' => 'PGW-007',
            'nama_pegawai' => 'Rahmat Baker',
            'jabatan' => 'Baker Donat & Roti',
        ]);
        $inactive = Pegawai::factory()->nonaktif()->create([
            'kode_pegawai' => 'PGW-008',
            'nama_pegawai' => 'Rahmat Nonaktif',
            'jabatan' => 'Baker Donat & Roti',
        ]);
        $other = Pegawai::factory()->create([
            'kode_pegawai' => 'PGW-009',
            'nama_pegawai' => 'Nurul Kasir',
            'jabatan' => 'Kasir & Admin Toko',
        ]);

        $response = $this->actingAs($manager)->get(route('manager.pegawai.index', [
            'q' => 'Rahmat',
            'status' => 'aktif',
        ]));

        $response->assertOk()
            ->assertViewHas('suggestedKode', 'PGW-010')
            ->assertSee($matching->nama_pegawai)
            ->assertDontSee($inactive->nama_pegawai)
            ->assertDontSee($other->nama_pegawai);
    });

    it('escapes HTML characters in employee fields on the management table', function () {
        $manager = createPegawaiCrudUser('manager');
        Pegawai::factory()->create([
            'kode_pegawai' => 'PGW-001',
            'nama_pegawai' => '<script>alert("xss")</script>',
        ]);

        $response = $this->actingAs($manager)->get(route('manager.pegawai.index'));

        $response->assertOk()
            ->assertSee('<script>alert("xss")</script>')
            ->assertDontSee('<script>alert("xss")</script>', false);
    });
});

describe('store', function () {
    it('forbids non-manager roles from creating an employee', function () {
        $admin = createPegawaiCrudUser('admin');

        $response = $this->actingAs($admin)->post(route('manager.pegawai.store'), [
            'kode_pegawai' => 'PGW-001',
            'nama_pegawai' => 'Rahmat Hidayat',
            'jabatan' => 'Baker Donat & Roti',
            'tgl_masuk' => '2026-01-15',
            'status' => 'aktif',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('pegawai', 0);
    });

    it('creates a new employee and redirects with a success message', function () {
        $manager = createPegawaiCrudUser('manager');

        $response = $this->actingAs($manager)->post(route('manager.pegawai.store'), [
            'kode_pegawai' => 'PGW-101',
            'nama_pegawai' => 'Rahmat Hidayat',
            'jabatan' => 'Kepala Produksi & Baker',
            'telepon' => '0812-5110-2233',
            'alamat' => 'Jl. Ahmad Yani Km. 21, Banjarbaru',
            'tgl_masuk' => '2026-02-01',
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHas('success', 'Data pegawai baru berhasil ditambahkan.');
        $this->assertDatabaseHas('pegawai', [
            'kode_pegawai' => 'PGW-101',
            'nama_pegawai' => 'Rahmat Hidayat',
            'jabatan' => 'Kepala Produksi & Baker',
            'telepon' => '0812-5110-2233',
            'status' => 'aktif',
        ]);
    });

    it('rejects an empty payload and reports required field validation errors', function () {
        $manager = createPegawaiCrudUser('manager');

        $response = $this->actingAs($manager)
            ->from(route('manager.pegawai.index'))
            ->post(route('manager.pegawai.store'), []);

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHasErrors([
                'kode_pegawai' => 'The kode pegawai field is required.',
                'nama_pegawai' => 'The nama pegawai field is required.',
                'jabatan' => 'The jabatan field is required.',
                'tgl_masuk' => 'The tgl masuk field is required.',
                'status' => 'The status field is required.',
            ]);
        $this->assertDatabaseCount('pegawai', 0);
    });

    it('rejects a duplicate employee code', function () {
        $manager = createPegawaiCrudUser('manager');
        Pegawai::factory()->create(['kode_pegawai' => 'PGW-001']);

        $response = $this->actingAs($manager)
            ->from(route('manager.pegawai.index'))
            ->post(route('manager.pegawai.store'), [
                'kode_pegawai' => 'PGW-001',
                'nama_pegawai' => 'Pegawai Duplikat',
                'jabatan' => 'Staf Pengemasan',
                'tgl_masuk' => '2026-03-10',
                'status' => 'aktif',
            ]);

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHasErrors([
                'kode_pegawai' => 'The kode pegawai has already been taken.',
            ]);
        $this->assertDatabaseCount('pegawai', 1);
    });

    it('rejects an invalid employee status value', function () {
        $manager = createPegawaiCrudUser('manager');

        $response = $this->actingAs($manager)
            ->from(route('manager.pegawai.index'))
            ->post(route('manager.pegawai.store'), [
                'kode_pegawai' => 'PGW-002',
                'nama_pegawai' => 'Pegawai Status Invalid',
                'jabatan' => 'Kurir Pengiriman',
                'tgl_masuk' => '2026-03-10',
                'status' => 'cuti',
            ]);

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHasErrors([
                'status' => 'The selected status is invalid.',
            ]);
        $this->assertDatabaseCount('pegawai', 0);
    });
});

describe('update', function () {
    it('updates an existing employee while preserving uniqueness on its own code', function () {
        $manager = createPegawaiCrudUser('manager');
        $pegawai = Pegawai::factory()->create([
            'kode_pegawai' => 'PGW-001',
            'nama_pegawai' => 'Nama Lama',
            'jabatan' => 'Staf Pengemasan',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($manager)->put(route('manager.pegawai.update', $pegawai->id_pegawai), [
            'kode_pegawai' => 'PGW-001',
            'nama_pegawai' => 'Nama Baru Diperbarui',
            'jabatan' => 'Kepala Produksi & Baker',
            'telepon' => '0812-9999-8888',
            'alamat' => 'Alamat Baru Banjarbaru',
            'tgl_masuk' => '2025-05-20',
            'status' => 'nonaktif',
        ]);

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHas('success', 'Data pegawai berhasil diperbarui.');
        $this->assertDatabaseHas('pegawai', [
            'id_pegawai' => $pegawai->id_pegawai,
            'kode_pegawai' => 'PGW-001',
            'nama_pegawai' => 'Nama Baru Diperbarui',
            'jabatan' => 'Kepala Produksi & Baker',
            'status' => 'nonaktif',
        ]);
    });

    it('rejects updating an employee code to a code owned by another employee', function () {
        $manager = createPegawaiCrudUser('manager');
        Pegawai::factory()->create(['kode_pegawai' => 'PGW-001']);
        $target = Pegawai::factory()->create([
            'kode_pegawai' => 'PGW-002',
            'nama_pegawai' => 'Pegawai Kedua',
        ]);

        $response = $this->actingAs($manager)
            ->from(route('manager.pegawai.index'))
            ->put(route('manager.pegawai.update', $target->id_pegawai), [
                'kode_pegawai' => 'PGW-001',
                'nama_pegawai' => 'Pegawai Kedua',
                'jabatan' => 'Kasir & Admin Toko',
                'tgl_masuk' => '2025-06-01',
                'status' => 'aktif',
            ]);

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHasErrors([
                'kode_pegawai' => 'The kode pegawai has already been taken.',
            ]);
        expect($target->fresh()->kode_pegawai)->toBe('PGW-002');
    });

    it('returns 404 when updating a non-existent employee', function () {
        $manager = createPegawaiCrudUser('manager');

        $response = $this->actingAs($manager)->put(route('manager.pegawai.update', 99999), [
            'kode_pegawai' => 'PGW-999',
            'nama_pegawai' => 'Tidak Ada',
            'jabatan' => 'Kasir & Admin Toko',
            'tgl_masuk' => '2025-06-01',
            'status' => 'aktif',
        ]);

        $response->assertNotFound();
    });
});

describe('destroy', function () {
    it('forbids non-manager roles from deleting an employee', function () {
        $admin = createPegawaiCrudUser('admin');
        $pegawai = Pegawai::factory()->create();

        $response = $this->actingAs($admin)->delete(route('manager.pegawai.destroy', $pegawai->id_pegawai));

        $response->assertForbidden();
        $this->assertModelExists($pegawai);
    });

    it('deletes an employee and redirects with a success message', function () {
        $manager = createPegawaiCrudUser('manager');
        $pegawai = Pegawai::factory()->create();

        $response = $this->actingAs($manager)->delete(route('manager.pegawai.destroy', $pegawai->id_pegawai));

        $response->assertRedirect(route('manager.pegawai.index'))
            ->assertSessionHas('success', 'Data pegawai berhasil dihapus.');
        $this->assertModelMissing($pegawai);
    });

    it('returns 404 when deleting a non-existent employee', function () {
        $manager = createPegawaiCrudUser('manager');

        $response = $this->actingAs($manager)->delete(route('manager.pegawai.destroy', 99999));

        $response->assertNotFound();
    });
});
