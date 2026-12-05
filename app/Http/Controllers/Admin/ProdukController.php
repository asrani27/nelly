<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produk::with('kategori');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->query('kategori'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('q')) {
            $s = '%'.$request->query('q').'%';
            $query->where(function ($q) use ($s) {
                $q->where('nama_produk', 'like', $s)
                    ->orWhere('kode_produk', 'like', $s);
            });
        }

        $produk = $query->latest('id_produk')->paginate(12)->withQueryString();
        $kategori = Kategori::all();

        return view('admin.produk.index', compact('produk', 'kategori'));
    }

    public function create(): View
    {
        $kategori = Kategori::all();
        // Generate automatic product code PRD-XXX-001
        $count = Produk::count() + 1;
        $autoCode = 'PRD-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT);

        return view('admin.produk.create', compact('kategori', 'autoCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'kode_produk' => ['required', 'string', 'max:30', 'unique:produk,kode_produk'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat_gram' => ['required', 'numeric', 'min:1'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'gambar.max' => 'Ukuran gambar produk maksimal 2MB.',
            'gambar.mimes' => 'Format gambar harus berupa JPG, JPEG, atau PNG.',
        ]);

        $imagePath = null;
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('products', 'public');
        }

        Produk::create([
            'id_kategori' => $validated['id_kategori'],
            'kode_produk' => $validated['kode_produk'],
            'nama_produk' => $validated['nama_produk'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'berat_gram' => $validated['berat_gram'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
            'gambar' => $imagePath,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function edit(int $id): View
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();

        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'kode_produk' => ['required', 'string', 'max:30', 'unique:produk,kode_produk,'.$id.',id_produk'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat_gram' => ['required', 'numeric', 'min:1'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'gambar.max' => 'Ukuran gambar produk maksimal 2MB.',
            'gambar.mimes' => 'Format gambar harus berupa JPG, JPEG, atau PNG.',
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old uploaded image if exists and not an svg placeholder
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar) && ! str_ends_with($produk->gambar, '.svg')) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        } else {
            unset($validated['gambar']);
        }

        $produk->update($validated);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk '.$produk->nama_produk.' berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $produk = Produk::withCount('detailPesanan')->findOrFail($id);

        if ($produk->detail_pesanan_count > 0) {
            $produk->update(['status' => 'nonaktif']);

            return back()->with('info', 'Produk memiliki riwayat transaksi, sehingga statusnya dinonaktifkan (bukan dihapus permanen).');
        }

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar) && ! str_ends_with($produk->gambar, '.svg')) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus permanen.');
    }
}
