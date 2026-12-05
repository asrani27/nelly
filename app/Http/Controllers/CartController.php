<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $totalHarga = 0;
        $totalBerat = 0;
        $totalItem = 0;

        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['jumlah'];
            $totalBerat += $item['berat_gram'] * $item['jumlah'];
            $totalItem += $item['jumlah'];
        }

        return view('frontend.keranjang', compact('cart', 'totalHarga', 'totalBerat', 'totalItem'));
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $produk = Produk::findOrFail($validated['id_produk']);

        if ($produk->status !== 'aktif') {
            return back()->with('error', 'Produk ini sedang tidak tersedia untuk dipesan.');
        }

        $cart = session()->get('cart', []);
        $currentQty = isset($cart[$produk->id_produk]) ? $cart[$produk->id_produk]['jumlah'] : 0;
        $newQty = $currentQty + $validated['jumlah'];

        if ($newQty > $produk->stok) {
            $msg = 'Maaf, stok '.$produk->nama_produk.' tersisa '.$produk->stok.' item (keranjang Anda sudah memiliki '.$currentQty.' item).';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $cart[$produk->id_produk] = [
            'id_produk' => $produk->id_produk,
            'kode_produk' => $produk->kode_produk,
            'nama_produk' => $produk->nama_produk,
            'harga' => (float) $produk->harga,
            'berat_gram' => (float) $produk->berat_gram,
            'gambar' => $produk->gambar_url,
            'jumlah' => $newQty,
            'stok' => $produk->stok,
        ];

        session()->put('cart', $cart);

        $msg = 'Berhasil menambahkan '.$produk->nama_produk.' ke keranjang belanja!';
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'cart_count' => array_sum(array_column($cart, 'jumlah')),
            ]);
        }

        return back()->with('success', $msg);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_produk' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);
        $id = $validated['id_produk'];

        if (isset($cart[$id])) {
            $produk = Produk::find($id);
            if (! $produk || $validated['jumlah'] > $produk->stok) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia ('.($produk ? $produk->stok : 0).' item).');
            }

            $cart[$id]['jumlah'] = $validated['jumlah'];
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah pesanan berhasil diperbarui.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $id = $request->input('id_produk');
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('info', 'Keranjang belanja telah dikosongkan.');
    }
}
