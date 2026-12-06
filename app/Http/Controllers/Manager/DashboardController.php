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
        $paidStatuses = ['diproses', 'dikirim', 'selesai'];

        $totalOmset = (float) Pesanan::whereIn('status_pesanan', $paidStatuses)->sum('total_bayar');
        $omsetBulanIni = (float) Pesanan::whereIn('status_pesanan', $paidStatuses)
            ->where(function ($query) use ($thisMonth) {
                $query->where('tgl_pesanan', '>=', $thisMonth)
                    ->orWhere('updated_at', '>=', $thisMonth);
            })
            ->sum('total_bayar');
        $omsetHariIni = (float) Pesanan::whereIn('status_pesanan', $paidStatuses)
            ->where(function ($query) use ($today) {
                $query->whereDate('tgl_pesanan', $today)
                    ->orWhereDate('updated_at', $today);
            })
            ->sum('total_bayar');

        $totalTransaksiSelesai = Pesanan::whereIn('status_pesanan', $paidStatuses)->count();
        $rataRataTransaksi = $totalTransaksiSelesai > 0 ? $totalOmset / $totalTransaksiSelesai : 0;

        // Top 5 Produk Terlaris
        $topProduk = DetailPesanan::join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->whereIn('pesanan.status_pesanan', $paidStatuses)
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
            $val = Pesanan::whereIn('status_pesanan', $paidStatuses)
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
