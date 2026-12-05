<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SvgAssetSeeder extends Seeder
{
    public function run(): void
    {
        $productsDir = storage_path('app/public/products');
        $paymentDir = storage_path('app/public/payment-proofs');
        File::ensureDirectoryExists($productsDir);
        File::ensureDirectoryExists($paymentDir);

        $items = [
            'donat-coklat-lumer.svg' => ['Donat Coklat Lumer Keju', '#ffd54f', '🍩'],
            'donat-tiramisu-almond.svg' => ['Donat Tiramisu Almond', '#ffecb3', '🍩'],
            'donat-snow-sugar.svg' => ['Donat Snow Sugar', '#e0e0e0', '🍩'],
            'donat-matcha.svg' => ['Donat Matcha Green Tea', '#dcedc8', '🍵'],
            'roti-sobek-coklat.svg' => ['Roti Sobek Coklat Keju', '#ffe0b2', '🍞'],
            'roti-abon-sapi.svg' => ['Roti Floss Abon Sapi', '#ffcc80', '🥪'],
            'roti-pizza-mini.svg' => ['Roti Pizza Mini Smoked Beef', '#ffcdd2', '🍕'],
            'fudgy-brownies.svg' => ['Fudgy Brownies Shiny Crust', '#d7ccc8', '🍫'],
            'chiffon-pandan.svg' => ['Chiffon Pandan Keju', '#c8e6c9', '🍰'],
            'black-forest-cake.svg' => ['Black Forest Cake 20cm', '#cfd8dc', '🎂'],
            'bolu-gulung.svg' => ['Bolu Gulung Durian/Pandan', '#fff9c4', '🥮'],
            'lapis-legit.svg' => ['Lapis Legit Harum Manis', '#ffe0b2', '🥞'],
            'croissant-butter.svg' => ['Croissant Butter Crispy', '#fff8e1', '🥐'],
            'cheese-puff.svg' => ['Cheese Puff Pastry Stik', '#fffde7', '🥖'],
        ];

        foreach ($items as $name => $data) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" width="100%" height="100%">'
                .'<rect width="400" height="300" rx="16" fill="'.$data[1].'"/>'
                .'<circle cx="200" cy="130" r="75" fill="#ffffff" opacity="0.6"/>'
                .'<text x="200" y="155" font-size="65" text-anchor="middle">'.$data[2].'</text>'
                .'<rect x="30" y="225" width="340" height="55" rx="10" fill="#ffffff" opacity="0.95"/>'
                .'<text x="200" y="258" font-family="sans-serif" font-size="14" font-weight="bold" fill="#3e2723" text-anchor="middle">'.htmlspecialchars($data[0]).'</text>'
                .'<text x="200" y="274" font-family="sans-serif" font-size="11" fill="#795548" text-anchor="middle">Sari Rasa Donut &amp; Bakery Banjarbaru</text>'
                .'</svg>';
            File::put($productsDir.'/'.$name, $svg);
        }

        $proofSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 500" width="100%" height="100%">'
            .'<rect width="400" height="500" rx="12" fill="#ffffff" stroke="#cbd5e1" stroke-width="2"/>'
            .'<rect width="400" height="70" rx="12" fill="#0284c7"/>'
            .'<text x="200" y="45" font-family="sans-serif" font-size="18" font-weight="bold" fill="#ffffff" text-anchor="middle">BUKTI RESMI TRANSFER</text>'
            .'<circle cx="200" cy="140" r="30" fill="#dcfce7"/>'
            .'<text x="200" y="148" font-family="sans-serif" font-size="28" fill="#16a34a" text-anchor="middle">✓</text>'
            .'<text x="200" y="200" font-family="sans-serif" font-size="16" font-weight="bold" fill="#0f172a" text-anchor="middle">TRANSFER BERHASIL</text>'
            .'<text x="50" y="250" font-family="sans-serif" font-size="13" fill="#64748b">Penerima:</text>'
            .'<text x="350" y="250" font-family="sans-serif" font-size="13" font-weight="bold" fill="#1e293b" text-anchor="end">Toko Kue Sari Rasa</text>'
            .'<text x="50" y="290" font-family="sans-serif" font-size="13" fill="#64748b">Bank Tujuan:</text>'
            .'<text x="350" y="290" font-family="sans-serif" font-size="13" font-weight="bold" fill="#1e293b" text-anchor="end">BCA 0838-1234-56</text>'
            .'<text x="50" y="330" font-family="sans-serif" font-size="13" fill="#64748b">Status:</text>'
            .'<text x="350" y="330" font-family="sans-serif" font-size="13" font-weight="bold" fill="#16a34a" text-anchor="end">LUNAS / BERHASIL</text>'
            .'</svg>';
        File::put($paymentDir.'/sample-transfer.svg', $proofSvg);
    }
}
