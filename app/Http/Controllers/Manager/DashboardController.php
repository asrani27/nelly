<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $totalOmset = (float) Pesanan::where('status_pesanan', 'selesai')->sum('total_bayar');
        $omsetBulanIni = (float) Pesanan::where('status_pesanan', 'selesai')
            ->where('tgl_pesanan', '>=', $thisMonth)
            ->sum('total_bayar');
        $omsetHariIni = (float) Pesanan::where('status_pesanan', 'selesai')
            ->whereDate('tgl_pesanan', $today)
            ->sum('total_bayar');

        $totalTransaksiSelesai = Pesanan::where('status_pesanan', 'selesai')->count();
        $rataRataTransaksi = $totalTransaksiSelesai > 0 ? $totalOmset / $totalTransaksiSelesai : 0;

        // Top 5 Produk Terlaris
        $topProduk = DetailPesanan::join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->where('pesanan.status_pesanan', 'selesai')
            ->select('produk.nama_produk', DB::raw('SUM(detail_pesanan.jumlah) as total_qty'))
            ->groupBy('produk.id_produk', 'produk.nama_produk')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Tren Penjualan 14 Hari Terakhir
        $chartLabels = [];
        $chartValues = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $chartLabels[] = $day->format('d M');
            $val = Pesanan::where('status_pesanan', 'selesai')
                ->whereDate('tgl_pesanan', $day->toDateString())
                ->sum('total_bayar');
            $chartValues[] = (float) $val;
        }

        // Distribusi Status Pesanan
        $statusPesanan = Pesanan::select('status_pesanan', DB::raw('count(*) as count'))
            ->groupBy('status_pesanan')
            ->pluck('count', 'status_pesanan')
            ->toArray();

        return view('manager.dashboard', compact(
            'totalOmset',
            'omsetBulanIni',
            'omsetHariIni',
            'totalTransaksiSelesai',
            'rataRataTransaksi',
            'topProduk',
            'chartLabels',
            'chartValues',
            'statusPesanan'
        ));
    }
}
