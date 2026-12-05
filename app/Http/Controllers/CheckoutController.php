<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\WilayahPengiriman;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $user = Auth::user();
        $wilayah = WilayahPengiriman::orderBy('kota_kabupaten')->orderBy('kecamatan')->get();

        $subtotal = 0;
        $totalBerat = 0;
        foreach ($cart as $item) {
            $subtotal += $item['harga'] * $item['jumlah'];
            $totalBerat += $item['berat_gram'] * $item['jumlah'];
        }

        return view('frontend.checkout', compact('cart', 'user', 'wilayah', 'subtotal', 'totalBerat'));
    }

    public function process(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('katalog')->with('error', 'Keranjang Anda kosong.');
        }

        $validated = $request->validate([
            'id_wilayah' => ['required', 'integer', 'exists:wilayah_pengiriman,id_wilayah'],
            'telepon_penerima' => ['required', 'string', 'max:20'],
            'alamat_tujuan' => ['required', 'string', 'max:500'],
            'catatan_pesanan' => ['nullable', 'string', 'max:500'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $wilayah = WilayahPengiriman::findOrFail($validated['id_wilayah']);

        try {
            $pesanan = DB::transaction(function () use ($cart, $user, $wilayah, $validated) {
                // 1. Verify stocks with lockForUpdate to avoid race conditions
                $totalHargaProduk = 0;
                $productsToUpdate = [];

                foreach ($cart as $item) {
                    $prod = Produk::where('id_produk', $item['id_produk'])->lockForUpdate()->firstOrFail();

                    if ($prod->stok < $item['jumlah']) {
                        throw new \Exception('Maaf, stok '.$prod->nama_produk.' tidak mencukupi (tersedia: '.$prod->stok.' item).');
                    }

                    $sub = (float) $prod->harga * $item['jumlah'];
                    $totalHargaProduk += $sub;
                    $productsToUpdate[] = [
                        'model' => $prod,
                        'qty' => $item['jumlah'],
                        'harga' => (float) $prod->harga,
                        'subtotal' => $sub,
                    ];
                }

                // 2. Generate unique order number format: SR-YYYYMMDD-XXXX
                $dateStr = Carbon::now()->format('Ymd');
                $lastOrder = Pesanan::where('nomor_pesanan', 'like', "SR-{$dateStr}-%")
                    ->latest('id_pesanan')
                    ->first();

                $nextNumber = 1;
                if ($lastOrder) {
                    $parts = explode('-', $lastOrder->nomor_pesanan);
                    if (isset($parts[2]) && is_numeric($parts[2])) {
                        $nextNumber = ((int) $parts[2]) + 1;
                    }
                }

                $nomorPesanan = sprintf('SR-%s-%04d', $dateStr, $nextNumber);

                $ongkir = (float) $wilayah->tarif_ongkir;
                $totalBayar = $totalHargaProduk + $ongkir;

                // 3. Create pesanan
                $pesanan = Pesanan::create([
                    'nomor_pesanan' => $nomorPesanan,
                    'id_user' => $user->id_user,
                    'id_wilayah' => $wilayah->id_wilayah,
                    'tgl_pesanan' => Carbon::now(),
                    'total_harga_produk' => $totalHargaProduk,
                    'ongkir' => $ongkir,
                    'total_bayar' => $totalBayar,
                    'alamat_tujuan' => $validated['alamat_tujuan'],
                    'telepon_penerima' => $validated['telepon_penerima'],
                    'catatan_pesanan' => $validated['catatan_pesanan'] ?? null,
                    'status_pesanan' => 'pending',
                ]);

                // 4. Create detail_pesanan & decrement product stock
                foreach ($productsToUpdate as $p) {
                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'id_produk' => $p['model']->id_produk,
                        'harga_satuan' => $p['harga'],
                        'jumlah' => $p['qty'],
                        'subtotal' => $p['subtotal'],
                    ]);

                    $p['model']->decrement('stok', $p['qty']);
                }

                return $pesanan;
            });

            // Clear cart
            session()->forget('cart');

            return redirect()->route('pesanan.detail', $pesanan->nomor_pesanan)
                ->with('success', 'Pesanan Anda berhasil dibuat dengan nomor '.$pesanan->nomor_pesanan.'. Silakan lakukan pembayaran dan unggah bukti transfer.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
