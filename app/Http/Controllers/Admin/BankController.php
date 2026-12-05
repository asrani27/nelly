<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankToko;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankController extends Controller
{
    public function index(): View
    {
        $banks = BankToko::all();

        return view('admin.bank.index', compact('banks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bank' => ['required', 'string', 'max:100'],
            'no_rekening' => ['required', 'string', 'max:50'],
            'atas_nama' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        BankToko::create($validated);

        return back()->with('success', 'Rekening bank toko baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $bank = BankToko::findOrFail($id);

        $validated = $request->validate([
            'nama_bank' => ['required', 'string', 'max:100'],
            'no_rekening' => ['required', 'string', 'max:50'],
            'atas_nama' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $bank->update($validated);

        return back()->with('success', 'Data rekening bank berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $bank = BankToko::withCount('konfirmasiPembayaran')->findOrFail($id);

        if ($bank->konfirmasi_pembayaran_count > 0) {
            $bank->update(['is_active' => false]);

            return back()->with('info', 'Rekening memiliki riwayat transaksi konfirmasi, sehingga dinonaktifkan (bukan dihapus).');
        }

        $bank->delete();

        return back()->with('success', 'Rekening bank berhasil dihapus.');
    }
}
