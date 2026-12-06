<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KonfirmasiPembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $stats = [
            'pesanan_baru' => Pesanan::where('status_pesanan', 'pending')->count(),
            'menunggu_verifikasi' => Pesanan::where('status_pesanan', 'menunggu_verifikasi')->count(),
            'diproses' => Pesanan::where('status_pesanan', 'diproses')->count(),
            'dikirim' => Pesanan::where('status_pesanan', 'dikirim')->count(),
            'total_selesai' => Pesanan::where('status_pesanan', 'selesai')->count(),
            'omset_hari_ini' => (float) Pesanan::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
                ->where(function ($query) use ($today) {
                    $query->whereDate('tgl_pesanan', $today)
                        ->orWhereDate('updated_at', $today);
                })
                ->sum('total_bayar'),
            'total_produk' => Produk::count(),
            'stok_menipis' => Produk::where('stok', '<=', 10)->count(),
            'total_pelanggan' => User::whereHas('role', fn ($q) => $q->where('nama_role', 'pelanggan'))->count(),
        ];

        $pesananMenunggu = Pesanan::with(['user', 'wilayah', 'konfirmasiPembayaran'])
            ->whereIn('status_pesanan', ['menunggu_verifikasi', 'pending', 'diproses'])
            ->latest('tgl_pesanan')
            ->take(8)
            ->get();

        $verifikasiTerbaru = KonfirmasiPembayaran::with(['pesanan.user', 'bank'])
            ->where('status_verifikasi', 'menunggu')
            ->latest('id_konfirmasi')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pesananMenunggu', 'verifikasiTerbaru'));
    }
}
