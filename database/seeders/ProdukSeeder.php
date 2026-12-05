<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $cats = Kategori::all()->pluck('id_kategori', 'slug');

        $produk = [
            ['cat' => 'donat-klasik-glazed', 'kode' => 'PRD-DNT-001', 'nama' => 'Donat Coklat Lumer Keju', 'harga' => 6500, 'stok' => 85, 'berat' => 80, 'desc' => 'Donat empuk dengan lumeran coklat lezat dan taburan keju cheddar berlimpah.', 'img' => 'products/donat-coklat-lumer.svg'],
            ['cat' => 'donat-klasik-glazed', 'kode' => 'PRD-DNT-002', 'nama' => 'Donat Glazed Tiramisu Almond', 'harga' => 7500, 'stok' => 70, 'berat' => 85, 'desc' => 'Donat lembut berlapis glaze tiramisu aromatik dan potongan kacang almond panggang.', 'img' => 'products/donat-tiramisu-almond.svg'],
            ['cat' => 'donat-klasik-glazed', 'kode' => 'PRD-DNT-003', 'nama' => 'Donat Snow Sugar Klasik', 'harga' => 5000, 'stok' => 100, 'berat' => 75, 'desc' => 'Donat kampung tradisional khas Sari Rasa dengan taburan gula salju dingin.', 'img' => 'products/donat-snow-sugar.svg'],
            ['cat' => 'donat-klasik-glazed', 'kode' => 'PRD-DNT-004', 'nama' => 'Donat Matcha Green Tea', 'harga' => 7000, 'stok' => 45, 'berat' => 80, 'desc' => 'Donat dengan glaze teh hijau matcha asli Jepang dengan taburan white chocolate.', 'img' => 'products/donat-matcha.svg'],
            ['cat' => 'roti-manis-gurih', 'kode' => 'PRD-RTI-001', 'nama' => 'Roti Sobek Coklat Keju Melted', 'harga' => 16000, 'stok' => 60, 'berat' => 250, 'desc' => 'Roti sobek super montok berisi krim coklat belgian dan keju cheddar.', 'img' => 'products/roti-sobek-coklat.svg'],
            ['cat' => 'roti-manis-gurih', 'kode' => 'PRD-RTI-002', 'nama' => 'Roti Floss Abon Sapi Pedas', 'harga' => 9500, 'stok' => 65, 'berat' => 110, 'desc' => 'Roti bun lembut bertabur abon sapi asli berkualitas dan mayonaise spesial.', 'img' => 'products/roti-abon-sapi.svg'],
            ['cat' => 'roti-manis-gurih', 'kode' => 'PRD-RTI-003', 'nama' => 'Roti Pizza Mini Smoked Beef', 'harga' => 11000, 'stok' => 45, 'berat' => 120, 'desc' => 'Roti pizza mini bertabur potongan sosis sapi, smoked beef, keju mozarella melted.', 'img' => 'products/roti-pizza-mini.svg'],
            ['cat' => 'cake-brownies', 'kode' => 'PRD-BRW-001', 'nama' => 'Fudgy Brownies Shiny Crust', 'harga' => 45000, 'stok' => 35, 'berat' => 400, 'desc' => 'Brownies panggang dengan lapisan shiny crust renyah dan tekstur dalam fudgy padat coklat.', 'img' => 'products/fudgy-brownies.svg'],
            ['cat' => 'cake-brownies', 'kode' => 'PRD-BRW-002', 'nama' => 'Chiffon Pandan Keju Super Soft', 'harga' => 38000, 'stok' => 25, 'berat' => 350, 'desc' => 'Kue sifon pandan suji harum asli dengan taburan keju gurih mekar.', 'img' => 'products/chiffon-pandan.svg'],
            ['cat' => 'bolu-tart-spesial', 'kode' => 'PRD-TRT-001', 'nama' => 'Black Forest Cake Klasik 20cm', 'harga' => 135000, 'stok' => 15, 'berat' => 850, 'desc' => 'Kue tart ulang tahun berlapis dark cherry, whipped cream segar, dan dark coklat.', 'img' => 'products/black-forest-cake.svg'],
            ['cat' => 'bolu-tart-spesial', 'kode' => 'PRD-TRT-002', 'nama' => 'Bolu Gulung Pandan Durian', 'harga' => 42000, 'stok' => 28, 'berat' => 350, 'desc' => 'Bolu gulung harum dengan selai durian asli berpadu adonan pandan lembut.', 'img' => 'products/bolu-gulung.svg'],
            ['cat' => 'bolu-tart-spesial', 'kode' => 'PRD-TRT-003', 'nama' => 'Lapis Legit Harum Manis Premium', 'harga' => 165000, 'stok' => 12, 'berat' => 900, 'desc' => 'Lapis legit berlapis kaya mentega Wijsman dan rempah spekuk tradisional.', 'img' => 'products/lapis-legit.svg'],
            ['cat' => 'pastry-cookies', 'kode' => 'PRD-PST-001', 'nama' => 'Croissant French Butter Crispy', 'harga' => 14000, 'stok' => 30, 'berat' => 90, 'desc' => 'Croissant renyah flaky keemasan dengan keharuman butter khas Prancis.', 'img' => 'products/croissant-butter.svg'],
            ['cat' => 'pastry-cookies', 'kode' => 'PRD-PST-002', 'nama' => 'Cheese Puff Pastry Stik Gurih', 'harga' => 18000, 'stok' => 40, 'berat' => 150, 'desc' => 'Stik pastry renyah bertabur keju edam gurih renyah cemilan favorit.', 'img' => 'products/cheese-puff.svg'],
        ];

        foreach ($produk as $p) {
            Produk::firstOrCreate(
                ['kode_produk' => $p['kode']],
                [
                    'id_kategori' => $cats[$p['cat']],
                    'nama_produk' => $p['nama'],
                    'harga' => $p['harga'],
                    'stok' => $p['stok'],
                    'berat_gram' => $p['berat'],
                    'deskripsi' => $p['desc'],
                    'gambar' => $p['img'],
                    'status' => 'aktif',
                ]
            );
        }
    }
}
