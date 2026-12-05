<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KonfirmasiPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiPembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $query = KonfirmasiPembayaran::with(['pesanan.user', 'pesanan.wilayah', 'bank']);

        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->query('status'));
        }

        $konfirmasi = $query->latest('id_konfirmasi')->paginate(15)->withQueryString();

        $counts = [
            'semua' => KonfirmasiPembayaran::count(),
            'menunggu' => KonfirmasiPembayaran::where('status_verifikasi', 'menunggu')->count(),
            'valid' => KonfirmasiPembayaran::where('status_verifikasi', 'valid')->count(),
            'tidak_valid' => KonfirmasiPembayaran::where('status_verifikasi', 'tidak_valid')->count(),
        ];

        return view('admin.verifikasi.index', compact('konfirmasi', 'counts'));
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $konfirmasi = KonfirmasiPembayaran::with('pesanan')->findOrFail($id);

        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:valid,tidak_valid'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($konfirmasi, $validated) {
            $konfirmasi->update([
                'status_verifikasi' => $validated['status_verifikasi'],
                'catatan_admin' => $validated['catatan_admin'],
            ]);

            if ($validated['status_verifikasi'] === 'valid') {
                $konfirmasi->pesanan->update([
                    'status_pesanan' => 'diproses',
                ]);
            } else {
                // If rejected, allow customer to re-upload proof
                $konfirmasi->pesanan->update([
                    'status_pesanan' => 'pending',
                ]);
            }
        });

        $msg = $validated['status_verifikasi'] === 'valid'
            ? 'Pembayaran pesanan '.$konfirmasi->pesanan->nomor_pesanan.' BERHASIL DISETUJUI. Status pesanan kini: Diproses.'
            : 'Pembayaran pesanan '.$konfirmasi->pesanan->nomor_pesanan.' TELAH DITOLAK dengan catatan admin.';

        return back()->with('success', $msg);
    }
}
