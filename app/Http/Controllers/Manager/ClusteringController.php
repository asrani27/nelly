<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\ClusteringAnalisis;
use App\Services\KMeansClusteringService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClusteringController extends Controller
{
    public function __construct(
        protected KMeansClusteringService $clusteringService
    ) {}

    public function index(): View
    {
        $defaultMulai = Carbon::now()->subDays(60)->format('Y-m-d');
        $defaultSelesai = Carbon::now()->format('Y-m-d');

        $latestAnalisis = ClusteringAnalisis::with(['clusteringDetail.produk.kategori', 'user'])
            ->latest('id_analisis')
            ->first();

        $chartData = null;
        if ($latestAnalisis) {
            $chartData = $this->formatChartData($latestAnalisis->clusteringDetail);
        }

        return view('manager.clustering.index', compact('defaultMulai', 'defaultSelesai', 'latestAnalisis', 'chartData'));
    }

    public function process(Request $request): View
    {
        $validated = $request->validate([
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
        ]);

        $result = $this->clusteringService->cluster(
            $validated['periode_mulai'],
            $validated['periode_selesai'],
            Auth::id()
        );

        $analisis = $result['analisis']->load('clusteringDetail.produk.kategori');
        $chartData = $this->formatChartData($analisis->clusteringDetail);

        return view('manager.clustering.result', compact('result', 'analisis', 'chartData'));
    }

    public function history(): View
    {
        $riwayat = ClusteringAnalisis::with(['user', 'clusteringDetail'])
            ->withCount('clusteringDetail')
            ->latest('id_analisis')
            ->paginate(15);

        return view('manager.clustering.history', compact('riwayat'));
    }

    public function show(int $id): View
    {
        $analisis = ClusteringAnalisis::with(['user', 'clusteringDetail.produk.kategori'])->findOrFail($id);
        $chartData = $this->formatChartData($analisis->clusteringDetail);

        return view('manager.clustering.show', compact('analisis', 'chartData'));
    }

    /**
     * Format clustering details for Chart.js scatter plot.
     *
     * @param  Collection  $details
     * @return array<string, mixed>
     */
    protected function formatChartData($details): array
    {
        $groups = [
            'Sangat Laku' => [],
            'Laku' => [],
            'Kurang Laku' => [],
        ];

        foreach ($details as $d) {
            $cat = $d->cluster_kategori;
            if (! isset($groups[$cat])) {
                $groups[$cat] = [];
            }

            $groups[$cat][] = [
                'x' => (int) $d->frekuensi_transaksi, // X-axis: Frekuensi
                'y' => (int) $d->total_terjual,        // Y-axis: Total Terjual
                'label' => $d->produk?->nama_produk ?? 'Produk #'.$d->id_produk,
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sangat Laku',
                    'data' => $groups['Sangat Laku'],
                    'backgroundColor' => 'rgba(25, 135, 84, 0.85)',
                    'borderColor' => 'rgba(25, 135, 84, 1)',
                    'pointRadius' => 9,
                    'pointHoverRadius' => 12,
                ],
                [
                    'label' => 'Laku',
                    'data' => $groups['Laku'],
                    'backgroundColor' => 'rgba(13, 110, 253, 0.85)',
                    'borderColor' => 'rgba(13, 110, 253, 1)',
                    'pointRadius' => 8,
                    'pointHoverRadius' => 11,
                ],
                [
                    'label' => 'Kurang Laku',
                    'data' => $groups['Kurang Laku'],
                    'backgroundColor' => 'rgba(108, 117, 125, 0.85)',
                    'borderColor' => 'rgba(108, 117, 125, 1)',
                    'pointRadius' => 7,
                    'pointHoverRadius' => 10,
                ],
            ],
        ];
    }
}
