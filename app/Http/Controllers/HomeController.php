<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $kategori = Kategori::withCount('produk')->get();
        $produkTerbaru = Produk::with('kategori')
            ->where('status', 'aktif')
            ->latest('id_produk')
            ->take(8)
            ->get();

        $produkUnggulan = Produk::with('kategori')
            ->where('status', 'aktif')
            ->where('stok', '>', 0)
            ->orderBy('id_produk', 'asc')
            ->take(4)
            ->get();

        return view('frontend.home', compact('kategori', 'produkTerbaru', 'produkUnggulan'));
    }

    public function katalog(Request $request): View
    {
        $query = Produk::with('kategori')->where('status', 'aktif');

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('slug', $request->query('kategori'));
            });
        }

        if ($request->filled('q')) {
            $searchTerm = '%'.$request->query('q').'%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nama_produk', 'like', $searchTerm)
                    ->orWhere('kode_produk', 'like', $searchTerm)
                    ->orWhere('deskripsi', 'like', $searchTerm);
            });
        }

        if ($request->filled('sort')) {
            match ($request->query('sort')) {
                'harga_terendah' => $query->orderBy('harga', 'asc'),
                'harga_tertinggi' => $query->orderBy('harga', 'desc'),
                'nama' => $query->orderBy('nama_produk', 'asc'),
                default => $query->latest('id_produk'),
            };
        } else {
            $query->latest('id_produk');
        }

        $produk = $query->paginate(12)->withQueryString();
        $kategori = Kategori::withCount('produk')->get();

        return view('frontend.katalog', compact('produk', 'kategori'));
    }

    public function detail(int $id): View
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        $terkait = Produk::where('id_kategori', $produk->id_kategori)
            ->where('id_produk', '!=', $produk->id_produk)
            ->where('status', 'aktif')
            ->take(4)
            ->get();

        return view('frontend.detail', compact('produk', 'terkait'));
    }

    public function profil(): View
    {
        $user = Auth::user();

        return view('frontend.profil', compact('user'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,'.$user->id_user.',id_user'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
