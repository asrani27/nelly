<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pesanan::with(['user', 'wilayah', 'konfirmasiPembayaran']);

        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->query('status'));
        }

        if ($request->filled('jenis') && in_array($request->query('jenis'), ['online', 'offline'], true)) {
            $query->where('jenis_transaksi', $request->query('jenis'));
        }

        if ($request->filled('q')) {
            $s = '%'.$request->query('q').'%';
            $query->where(function ($q) use ($s) {
                $q->where('nomor_pesanan', 'like', $s)
                    ->orWhere('nama_pembeli', 'like', $s)
                    ->orWhere('telepon_penerima', 'like', $s)
                    ->orWhereHas('user', function ($qu) use ($s) {
                        $qu->where('nama_lengkap', 'like', $s);
                    });
            });
        }

        $pesanan = $query->latest('tgl_pesanan')->paginate(15)->withQueryString();

        $statusCounts = [
            'semua' => Pesanan::count(),
            'pending' => Pesanan::where('status_pesanan', 'pending')->count(),
            'menunggu_verifikasi' => Pesanan::where('status_pesanan', 'menunggu_verifikasi')->count(),
            'diproses' => Pesanan::where('status_pesanan', 'diproses')->count(),
            'dikirim' => Pesanan::where('status_pesanan', 'dikirim')->count(),
            'selesai' => Pesanan::where('status_pesanan', 'selesai')->count(),
            'dibatalkan' => Pesanan::where('status_pesanan', 'dibatalkan')->count(),
        ];

        return view('admin.pesanan.index', compact('pesanan', 'statusCounts'));
    }

    public function show(int $id): View
    {
        $pesanan = Pesanan::with(['user', 'wilayah', 'detailPesanan.produk', 'konfirmasiPembayaran.bank'])
            ->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $pesanan = Pesanan::with('detailPesanan.produk')->findOrFail($id);

        $validated = $request->validate([
            'status_pesanan' => ['required', 'in:pending,menunggu_verifikasi,diproses,dikirim,selesai,dibatalkan'],
            'nomor_resi' => ['nullable', 'string', 'max:100'],
            'catatan_kurir' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $pesanan->status_pesanan;
        $newStatus = $validated['status_pesanan'];

        DB::transaction(function () use ($pesanan, $validated, $oldStatus, $newStatus) {
            // If newly canceled, restore stocks
            if ($newStatus === 'dibatalkan' && $oldStatus !== 'dibatalkan') {
                foreach ($pesanan->detailPesanan as $detail) {
                    if ($detail->produk) {
                        $detail->produk->increment('stok', $detail->jumlah);
                    }
                }
            }

            // If reverting from canceled to active, check & decrement stock
            if ($oldStatus === 'dibatalkan' && $newStatus !== 'dibatalkan') {
                foreach ($pesanan->detailPesanan as $detail) {
                    if ($detail->produk) {
                        $detail->produk->decrement('stok', $detail->jumlah);
                    }
                }
            }

            $pesanan->update([
                'status_pesanan' => $newStatus,
                'nomor_resi' => $validated['nomor_resi'] ?? $pesanan->nomor_resi,
                'catatan_kurir' => $validated['catatan_kurir'] ?? $pesanan->catatan_kurir,
            ]);
        });

        return back()->with('success', 'Status pesanan '.$pesanan->nomor_pesanan.' berhasil diubah menjadi: '.$pesanan->status_label.'.');
    }
}
