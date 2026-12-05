<?php

namespace Database\Seeders;

use App\Models\BankToko;
use App\Models\DetailPesanan;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\WilayahPengiriman;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'pelanggan'))->get();
        $wilayahs = WilayahPengiriman::all();
        $banks = BankToko::where('is_active', true)->get();
        $produks = Produk::all();

        if ($customers->isEmpty() || $produks->isEmpty()) {
            return;
        }

        $now = Carbon::now();
        $orderCounter = 100;

        // Past completed orders
        for ($i = 0; $i < 24; $i++) {
            $daysAgo = rand(2, 55);
            $orderDate = $now->copy()->subDays($daysAgo)->subHours(rand(1, 10));
            $orderNum = 'SR-'.$orderDate->format('Ymd').'-'.str_pad((string) ++$orderCounter, 4, '0', STR_PAD_LEFT);

            $cust = $customers->random();
            $wil = $wilayahs->random();
            $bank = $banks->random();

            $totalHarga = 0;
            $items = [];
            foreach ($produks->random(rand(2, 3)) as $p) {
                $qty = str_contains($p->kode_produk, 'DNT') ? rand(3, 8) : rand(1, 3);
                $sub = $qty * (float) $p->harga;
                $totalHarga += $sub;
                $items[] = ['id' => $p->id_produk, 'harga' => $p->harga, 'qty' => $qty, 'sub' => $sub];
            }

            $ongkir = (float) $wil->tarif_ongkir;
            $totalBayar = $totalHarga + $ongkir;

            $pesanan = Pesanan::create([
                'nomor_pesanan' => $orderNum,
                'id_user' => $cust->id_user,
                'id_wilayah' => $wil->id_wilayah,
                'tgl_pesanan' => $orderDate,
                'total_harga_produk' => $totalHarga,
                'ongkir' => $ongkir,
                'total_bayar' => $totalBayar,
                'alamat_tujuan' => $cust->alamat ?? 'Landasan Ulin Utara, Banjarbaru',
                'telepon_penerima' => $cust->telepon ?? '081234567890',
                'catatan_pesanan' => 'Pesanan kue fresh.',
                'nomor_resi' => 'RESI-SR-'.rand(1000, 9999),
                'catatan_kurir' => 'Kurir Toko internal: Terkirim.',
                'status_pesanan' => 'selesai',
                'created_at' => $orderDate,
                'updated_at' => $orderDate->copy()->addHours(2),
            ]);

            foreach ($items as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $item['id'],
                    'harga_satuan' => $item['harga'],
                    'jumlah' => $item['qty'],
                    'subtotal' => $item['sub'],
                ]);
            }

            KonfirmasiPembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_bank' => $bank->id_bank,
                'nama_pengirim' => $cust->nama_lengkap,
                'bank_asal' => 'BCA Mobile',
                'jumlah_transfer' => $totalBayar,
                'bukti_transfer' => 'payment-proofs/sample-transfer.svg',
                'tgl_transfer' => $orderDate->copy()->addMinutes(10),
                'status_verifikasi' => 'valid',
                'catatan_admin' => 'Dana valid.',
                'created_at' => $orderDate->copy()->addMinutes(15),
            ]);
        }

        $p1 = $produks->first();
        $w0 = $wilayahs->first();
        $b0 = $banks->first();
        $c0 = $customers->first();

        $this->addOrder('9001', $c0, $w0, $p1, 'pending', $now->copy()->subHours(2));
        $this->addOrder('9002', $customers->skip(1)->first(), $w0, $p1, 'menunggu_verifikasi', $now->copy()->subHour(), $b0);
        $this->addOrder('9003', $c0, $w0, $p1, 'diproses', $now->copy()->subHours(4));
        $this->addOrder('9004', $c0, $w0, $p1, 'dikirim', $now->copy()->subHours(5));
    }

    private function addOrder($suffix, $cust, $wil, $p, $status, $date, $bank = null): void
    {
        $sub = 2 * (float) $p->harga;
        $ongkir = (float) $wil->tarif_ongkir;
        $total = $sub + $ongkir;

        $pesanan = Pesanan::create([
            'nomor_pesanan' => 'SR-'.$date->format('Ymd').'-'.$suffix,
            'id_user' => $cust->id_user,
            'id_wilayah' => $wil->id_wilayah,
            'tgl_pesanan' => $date,
            'total_harga_produk' => $sub,
            'ongkir' => $ongkir,
            'total_bayar' => $total,
            'alamat_tujuan' => $cust->alamat,
            'telepon_penerima' => $cust->telepon,
            'nomor_resi' => $status === 'dikirim' ? 'RESI-SR-TEST' : null,
            'catatan_kurir' => $status === 'dikirim' ? 'Kurir Anton otw' : null,
            'status_pesanan' => $status,
            'created_at' => $date,
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_produk' => $p->id_produk,
            'harga_satuan' => $p->harga,
            'jumlah' => 2,
            'subtotal' => $sub,
        ]);

        if ($bank || $status === 'menunggu_verifikasi') {
            KonfirmasiPembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_bank' => $bank ? $bank->id_bank : 1,
                'nama_pengirim' => $cust->nama_lengkap,
                'bank_asal' => 'Mandiri Livin',
                'jumlah_transfer' => $total,
                'bukti_transfer' => 'payment-proofs/sample-transfer.svg',
                'tgl_transfer' => $date->copy()->addMinutes(20),
                'status_verifikasi' => 'menunggu',
                'created_at' => $date->copy()->addMinutes(20),
            ]);
        }
    }
}
