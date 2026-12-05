<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $kategori = Kategori::withCount('produk')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $slug = Str::slug($validated['nama_kategori']);
        // Check uniqueness of slug
        $originalSlug = $slug;
        $counter = 1;
        while (Kategori::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$counter++;
        }

        Kategori::create([
            'nama_kategori' => $validated['nama_kategori'],
            'slug' => $slug,
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $slug = Str::slug($validated['nama_kategori']);
        $originalSlug = $slug;
        $counter = 1;
        while (Kategori::where('slug', $slug)->where('id_kategori', '!=', $id)->exists()) {
            $slug = $originalSlug.'-'.$counter++;
        }

        $kategori->update([
            'nama_kategori' => $validated['nama_kategori'],
            'slug' => $slug,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $kategori = Kategori::withCount('produk')->findOrFail($id);

        if ($kategori->produk_count > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh '.$kategori->produk_count.' produk.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
