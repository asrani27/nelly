<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WilayahPengiriman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WilayahController extends Controller
{
    public function index(): View
    {
        $wilayah = WilayahPengiriman::orderBy('kota_kabupaten')->orderBy('kecamatan')->get();

        return view('admin.wilayah.index', compact('wilayah'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provinsi' => ['required', 'string', 'max:100'],
            'kota_kabupaten' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'tarif_ongkir' => ['required', 'numeric', 'min:0'],
            'estimasi_hari' => ['nullable', 'string', 'max:50'],
        ]);

        WilayahPengiriman::create($validated);

        return back()->with('success', 'Wilayah pengiriman baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $wilayah = WilayahPengiriman::findOrFail($id);

        $validated = $request->validate([
            'provinsi' => ['required', 'string', 'max:100'],
            'kota_kabupaten' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'tarif_ongkir' => ['required', 'numeric', 'min:0'],
            'estimasi_hari' => ['nullable', 'string', 'max:50'],
        ]);

        $wilayah->update($validated);

        return back()->with('success', 'Data tarif wilayah berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $wilayah = WilayahPengiriman::withCount('pesanan')->findOrFail($id);

        if ($wilayah->pesanan_count > 0) {
            return back()->with('error', 'Wilayah tidak dapat dihapus karena pernah digunakan dalam '.$wilayah->pesanan_count.' transaksi pesanan.');
        }

        $wilayah->delete();

        return back()->with('success', 'Wilayah pengiriman berhasil dihapus.');
    }
}
