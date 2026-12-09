<?php

use App\Models\Pegawai;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function createEmployeeReportUser(string $roleName): User
{
    $role = Role::firstOrCreate(['nama_role' => $roleName]);

    return User::create([
        'id_role' => $role->id_role,
        'nama_lengkap' => 'Test '.ucfirst($roleName),
        'email' => $roleName.'_test@sarirasa.com',
        'username' => $roleName.'_test',
        'password' => Hash::make('password'),
    ]);
}

it('redirects unauthenticated visitors to the login page', function () {
    $response = $this->get(route('manager.laporan.pegawai'));

    $response->assertRedirect(route('login'));
});

it('forbids non-manager roles from accessing the employee report', function (string $roleName) {
    $user = createEmployeeReportUser($roleName);

    $response = $this->actingAs($user)->get(route('manager.laporan.pegawai'));

    $response->assertForbidden();
})->with([
    'admin role' => 'admin',
    'customer role' => 'pelanggan',
]);

it('renders the employee report and summary statistics for managers', function () {
    $manager = createEmployeeReportUser('manager');
    $baker = Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-101',
        'nama_pegawai' => 'Rahmat Hidayat',
        'jabatan' => 'Baker Donat & Roti',
    ]);
    Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-102',
        'nama_pegawai' => 'Nurul Aini',
        'jabatan' => 'Kasir & Admin Toko',
    ]);
    $nonaktif = Pegawai::factory()->nonaktif()->create([
        'kode_pegawai' => 'PGW-103',
        'nama_pegawai' => 'Syarifah Halimah',
        'jabatan' => 'Baker Donat & Roti',
    ]);

    $response = $this->actingAs($manager)->get(route('manager.laporan.pegawai'));

    $response->assertOk()
        ->assertSee('Laporan Data Pegawai')
        ->assertSee($baker->nama_pegawai)
        ->assertSee($nonaktif->nama_pegawai)
        ->assertViewHas('summary', [
            'total_pegawai' => 3,
            'pegawai_aktif' => 2,
            'pegawai_nonaktif' => 1,
            'total_jabatan' => 2,
        ]);
});

it('filters employees by position and status', function () {
    $manager = createEmployeeReportUser('manager');
    $bakerAktif = Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-201',
        'nama_pegawai' => 'Ahmad Baker Aktif',
        'jabatan' => 'Baker Donat & Roti',
    ]);
    $bakerNonaktif = Pegawai::factory()->nonaktif()->create([
        'kode_pegawai' => 'PGW-202',
        'nama_pegawai' => 'Budi Baker Nonaktif',
        'jabatan' => 'Baker Donat & Roti',
    ]);
    $kasirAktif = Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-203',
        'nama_pegawai' => 'Citra Kasir Aktif',
        'jabatan' => 'Kasir & Admin Toko',
    ]);

    $response = $this->actingAs($manager)->get(route('manager.laporan.pegawai', [
        'jabatan' => 'Baker Donat & Roti',
        'status' => 'aktif',
    ]));

    $response->assertOk()
        ->assertSee($bakerAktif->nama_pegawai)
        ->assertDontSee($bakerNonaktif->nama_pegawai)
        ->assertDontSee($kasirAktif->nama_pegawai);
});

it('renders the printable employee report layout when print mode is requested', function () {
    $manager = createEmployeeReportUser('manager');
    $pegawai = Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-301',
        'nama_pegawai' => 'Dewi Sartika',
        'jabatan' => 'Dekorator Cake & Tart',
    ]);

    $response = $this->actingAs($manager)->get(route('manager.laporan.pegawai', [
        'print' => 1,
    ]));

    $response->assertOk()
        ->assertSee('LAPORAN DATA PEGAWAI TOKO')
        ->assertSee($pegawai->kode_pegawai)
        ->assertSee($pegawai->nama_pegawai);
});

it('exports filtered employees as a UTF-8 CSV download', function () {
    $manager = createEmployeeReportUser('manager');
    $aktif = Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-401',
        'nama_pegawai' => 'Fitriani Putri',
        'jabatan' => 'Staf Pengemasan',
    ]);
    $nonaktif = Pegawai::factory()->nonaktif()->create([
        'kode_pegawai' => 'PGW-402',
        'nama_pegawai' => 'Hendra Nonaktif',
        'jabatan' => 'Staf Pengemasan',
    ]);

    $response = $this->actingAs($manager)->get(route('manager.laporan.pegawai', [
        'status' => 'aktif',
        'export' => 'csv',
    ]));

    $response->assertOk()
        ->assertHeader('Content-Disposition', 'attachment; filename="Laporan_Data_Pegawai.csv"');
    expect($response->headers->get('content-type'))->toContain('text/csv');
    expect($response->getContent())
        ->toContain($aktif->kode_pegawai)
        ->not->toContain($nonaktif->kode_pegawai);
});

it('escapes HTML characters in employee fields when rendering the report', function () {
    $manager = createEmployeeReportUser('manager');
    Pegawai::factory()->create([
        'kode_pegawai' => 'PGW-501',
        'nama_pegawai' => '<script>alert("xss")</script>',
        'jabatan' => '<b>Baker</b>',
    ]);

    $response = $this->actingAs($manager)->get(route('manager.laporan.pegawai'));

    $response->assertOk()
        ->assertSee('<script>alert("xss")</script>')
        ->assertDontSee('<script>alert("xss")</script>', false);
});
