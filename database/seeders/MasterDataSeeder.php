<?php

namespace Database\Seeders;

use App\Models\BankToko;
use App\Models\Kategori;
use App\Models\WilayahPengiriman;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bank Toko
        $banks = [
            ['nama_bank' => 'BCA (Bank Central Asia)', 'no_rekening' => '0838-1234-56', 'atas_nama' => 'Toko Kue Sari Rasa', 'is_active' => true],
            ['nama_bank' => 'BRI (Bank Rakyat Indonesia)', 'no_rekening' => '4521-01-009988-50-1', 'atas_nama' => 'Sari Rasa Bakery Banjarbaru', 'is_active' => true],
            ['nama_bank' => 'Bank Kalsel', 'no_rekening' => '100.02.04.12345.6', 'atas_nama' => 'Sari Rasa Donut & Bakery', 'is_active' => true],
            ['nama_bank' => 'Bank Mandiri', 'no_rekening' => '131-00-1234567-8', 'atas_nama' => 'H. Agus Santoso', 'is_active' => true],
        ];
        foreach ($banks as $b) {
            BankToko::firstOrCreate(['nama_bank' => $b['nama_bank']], $b);
        }

        // 2. Wilayah Pengiriman Banjarbaru & Sekitarnya
        $wilayah = [
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Landasan Ulin Utara', 'tarif_ongkir' => 8000, 'estimasi_hari' => 'Hari yang sama (1-3 jam)'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Landasan Ulin Timur', 'tarif_ongkir' => 10000, 'estimasi_hari' => 'Hari yang sama (2-4 jam)'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Landasan Ulin Barat', 'tarif_ongkir' => 10000, 'estimasi_hari' => 'Hari yang sama (2-4 jam)'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Liang Anggang', 'tarif_ongkir' => 10000, 'estimasi_hari' => 'Hari yang sama (2-4 jam)'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Banjarbaru Utara', 'tarif_ongkir' => 12000, 'estimasi_hari' => '1 Hari kerja'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Banjarbaru Selatan', 'tarif_ongkir' => 12000, 'estimasi_hari' => '1 Hari kerja'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarbaru', 'kecamatan' => 'Cempaka', 'tarif_ongkir' => 15000, 'estimasi_hari' => '1-2 Hari kerja'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjar', 'kecamatan' => 'Gambut', 'tarif_ongkir' => 12000, 'estimasi_hari' => '1 Hari kerja'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjar', 'kecamatan' => 'Martapura Kota', 'tarif_ongkir' => 18000, 'estimasi_hari' => '1-2 Hari kerja'],
            ['provinsi' => 'Kalimantan Selatan', 'kota_kabupaten' => 'Banjarmasin', 'kecamatan' => 'Banjarmasin Selatan', 'tarif_ongkir' => 20000, 'estimasi_hari' => '1-2 Hari kerja'],
        ];
        foreach ($wilayah as $w) {
            WilayahPengiriman::firstOrCreate(['kecamatan' => $w['kecamatan'], 'kota_kabupaten' => $w['kota_kabupaten']], $w);
        }

        // 3. Kategori
        $kategoriList = [
            'Donat Klasik & Glazed' => 'donat-klasik-glazed',
            'Roti Manis & Gurih' => 'roti-manis-gurih',
            'Cake & Brownies' => 'cake-brownies',
            'Bolu & Tart Spesial' => 'bolu-tart-spesial',
            'Pastry & Cookies' => 'pastry-cookies',
        ];
        foreach ($kategoriList as $nama => $slug) {
            Kategori::firstOrCreate(['slug' => $slug], ['nama_kategori' => $nama]);
        }
    }
}
