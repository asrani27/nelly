<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pegawaiList = [
            [
                'kode_pegawai' => 'PGW-001',
                'nama_pegawai' => 'Rahmat Hidayat',
                'jabatan' => 'Kepala Produksi & Baker',
                'telepon' => '0812-5110-2233',
                'alamat' => 'Jl. Ahmad Yani Km. 21 RT. 04 RW. 01, Landasan Ulin Utara, Banjarbaru',
                'tgl_masuk' => '2021-03-15',
                'status' => 'aktif',
            ],
            [
                'kode_pegawai' => 'PGW-002',
                'nama_pegawai' => 'Nurul Aini',
                'jabatan' => 'Kasir & Admin Toko',
                'telepon' => '0852-4890-1122',
                'alamat' => 'Jl. Golf Komp. Wengga Blok D No. 8, Landasan Ulin Utara, Banjarbaru',
                'tgl_masuk' => '2021-06-01',
                'status' => 'aktif',
            ],
            [
                'kode_pegawai' => 'PGW-003',
                'nama_pegawai' => 'Muhammad Rizky',
                'jabatan' => 'Baker Donat & Roti',
                'telepon' => '0813-4977-3344',
                'alamat' => 'Jl. Trikora Gg. Purnama No. 14, Liang Anggang, Banjarbaru',
                'tgl_masuk' => '2022-01-10',
                'status' => 'aktif',
            ],
            [
                'kode_pegawai' => 'PGW-004',
                'nama_pegawai' => 'Dewi Sartika',
                'jabatan' => 'Dekorator Cake & Tart',
                'telepon' => '0878-1544-6677',
                'alamat' => 'Jl. Karang Anyar 1 No. 27, Loktabat Utara, Banjarbaru',
                'tgl_masuk' => '2022-08-20',
                'status' => 'aktif',
            ],
            [
                'kode_pegawai' => 'PGW-005',
                'nama_pegawai' => 'Fitriani Putri',
                'jabatan' => 'Staf Pengemasan',
                'telepon' => '0821-5322-8899',
                'alamat' => 'Jl. Sukamara RT. 02 RW. 03, Landasan Ulin Barat, Banjarbaru',
                'tgl_masuk' => '2023-02-05',
                'status' => 'aktif',
            ],
            [
                'kode_pegawai' => 'PGW-006',
                'nama_pegawai' => 'Hendra Saputra',
                'jabatan' => 'Kurir Pengiriman',
                'telepon' => '0853-4611-9900',
                'alamat' => 'Jl. Kurnia RT. 05 RW. 02, Landasan Ulin Utara, Banjarbaru',
                'tgl_masuk' => '2023-07-12',
                'status' => 'aktif',
            ],
            [
                'kode_pegawai' => 'PGW-007',
                'nama_pegawai' => 'Syarifah Halimah',
                'jabatan' => 'Baker Donat & Roti',
                'telepon' => '0819-5288-4455',
                'alamat' => 'Jl. Mistar Cokrokusumo No. 52, Cempaka, Banjarbaru',
                'tgl_masuk' => '2022-04-18',
                'status' => 'nonaktif',
            ],
        ];

        foreach ($pegawaiList as $pegawai) {
            Pegawai::firstOrCreate(
                ['kode_pegawai' => $pegawai['kode_pegawai']],
                $pegawai
            );
        }
    }
}
