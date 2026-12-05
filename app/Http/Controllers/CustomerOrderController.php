<?php

namespace App\Http\Controllers;

use App\Models\BankToko;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $pesanan = Pesanan::with(['wilayah', 'detailPesanan.produk', 'konfirmasiPembayaran'])
            ->where('id_user', $user->id_user)
            ->latest('id_pesanan')
            ->paginate(10);

        return view('frontend.riwayat_pesanan', compact('pesanan'));
    }

    public function show(string $nomorPesanan): View
    {
        $user = Auth::user();

        // Customer can only view their own orders; admin and manager can view any order
        $pesananQuery = Pesanan::with(['wilayah', 'user', 'detailPesanan.produk', 'konfirmasiPembayaran.bank'])
            ->where('nomor_pesanan', $nomorPesanan);

        if (! $user->isAdmin() && ! $user->isManager()) {
            $pesananQuery->where('id_user', $user->id_user);
        }

        $pesanan = $pesananQuery->firstOrFail();
        $banks = BankToko::where('is_active', true)->get();

        return view('frontend.invoice', compact('pesanan', 'banks'));
    }

    public function confirmPayment(Request $request, string $nomorPesanan): RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::where('nomor_pesanan', $nomorPesanan)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        if (! in_array($pesanan->status_pesanan, ['pending', 'menunggu_verifikasi'], true)) {
            return back()->with('error', 'Status pesanan saat ini tidak memungkinkan pengunggahan bukti pembayaran ulang.');
        }

        $validated = $request->validate([
            'id_bank' => ['required', 'integer', 'exists:bank_toko,id_bank'],
            'nama_pengirim' => ['required', 'string', 'max:150'],
            'bank_asal' => ['required', 'string', 'max:100'],
            'jumlah_transfer' => ['required', 'numeric', 'min:1'],
            'tgl_transfer' => ['required', 'date'],
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'bukti_transfer.max' => 'Ukuran berkas bukti transfer tidak boleh melebihi 2MB.',
            'bukti_transfer.mimes' => 'Format berkas bukti transfer harus berupa JPG, JPEG, atau PNG.',
        ]);

        // Store file securely in public storage disk
        $path = $request->file('bukti_transfer')->store('payment-proofs', 'public');

        KonfirmasiPembayaran::updateOrCreate(
            ['id_pesanan' => $pesanan->id_pesanan],
            [
                'id_bank' => $validated['id_bank'],
                'nama_pengirim' => $validated['nama_pengirim'],
                'bank_asal' => $validated['bank_asal'],
                'jumlah_transfer' => $validated['jumlah_transfer'],
                'bukti_transfer' => $path,
                'tgl_transfer' => Carbon::parse($validated['tgl_transfer']),
                'status_verifikasi' => 'menunggu',
                'catatan_admin' => null,
            ]
        );

        $pesanan->update([
            'status_pesanan' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Kasir toko kami akan segera memverifikasi pesanan Anda.');
    }

    public function markReceived(string $nomorPesanan): RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::where('nomor_pesanan', $nomorPesanan)
            ->where('id_user', $user->id_user)
            ->firstOrFail();

        if ($pesanan->status_pesanan !== 'dikirim') {
            return back()->with('error', 'Pesanan hanya dapat diselesaikan jika sudah dalam status dikirim.');
        }

        $pesanan->update([
            'status_pesanan' => 'selesai',
        ]);

        return back()->with('success', 'Terima kasih! Pesanan telah selesai. Selamat menikmati donat & kue dari Sari Rasa.');
    }
}
