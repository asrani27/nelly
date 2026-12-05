<?php

namespace App\Services;

use App\Models\ClusteringAnalisis;
use App\Models\ClusteringDetail;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KMeansClusteringService
{
    /**
     * Run K-Means clustering algorithm for sales transaction data.
     *
     * @return array<string, mixed>
     */
    public function cluster(string $startDate, string $endDate, int $userId): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $products = Produk::with('kategori')->get();

        $sales = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->whereBetween('pesanan.tgl_pesanan', [$start, $end])
            ->whereNotIn('pesanan.status_pesanan', ['dibatalkan'])
            ->select(
                'detail_pesanan.id_produk',
                DB::raw('COALESCE(SUM(detail_pesanan.jumlah), 0) as total_terjual'),
                DB::raw('COUNT(DISTINCT pesanan.id_pesanan) as frekuensi_transaksi')
            )
            ->groupBy('detail_pesanan.id_produk')
            ->get()
            ->keyBy('id_produk');

        $dataset = [];
        foreach ($products as $p) {
            $m = $sales->get($p->id_produk);
            $dataset[] = [
                'produk' => $p,
                'id_produk' => $p->id_produk,
                'nama_produk' => $p->nama_produk,
                'kode_produk' => $p->kode_produk,
                'kategori' => $p->kategori?->nama_kategori ?? '-',
                'harga' => (float) $p->harga,
                'stok' => (int) $p->stok,
                'x1' => $m ? (int) $m->total_terjual : 0,
                'x2' => $m ? (int) $m->frekuensi_transaksi : 0,
                'cluster' => 0,
            ];
        }

        $n = count($dataset);
        if ($n < 3) {
            throw new \RuntimeException('Jumlah produk minimal 3 untuk pengelompokan K-Means.');
        }

        // Deterministic initial centroids (top, mid, low)
        usort($dataset, fn ($a, $b) => (($b['x1'] * 2) + $b['x2']) <=> (($a['x1'] * 2) + $a['x2']));
        $c = [
            0 => ['x1' => (float) $dataset[0]['x1'], 'x2' => (float) $dataset[0]['x2']],
            1 => ['x1' => (float) $dataset[(int) ($n / 2)]['x1'], 'x2' => (float) $dataset[(int) ($n / 2)]['x2']],
            2 => ['x1' => (float) $dataset[$n - 1]['x1'], 'x2' => (float) $dataset[$n - 1]['x2']],
        ];

        if ($c[0] == $c[1] && $c[1] == $c[2]) {
            $c[0]['x1'] += 2.0;
            $c[1]['x1'] += 1.0;
        }

        $iter = 0;
        $converged = false;
        $history = [];

        while (! $converged && $iter < 100) {
            $iter++;
            $groups = [[], [], []];

            foreach ($dataset as &$item) {
                $minD = INF;
                $bestK = 0;
                for ($k = 0; $k < 3; $k++) {
                    $d = sqrt(pow($item['x1'] - $c[$k]['x1'], 2) + pow($item['x2'] - $c[$k]['x2'], 2));
                    if ($d < $minD) {
                        $minD = $d;
                        $bestK = $k;
                    }
                }
                $item['cluster'] = $bestK;
                $groups[$bestK][] = $item;
            }
            unset($item);

            $newC = [];
            $maxShift = 0.0;
            for ($k = 0; $k < 3; $k++) {
                $pts = $groups[$k];
                $cnt = count($pts);
                $newC[$k] = $cnt > 0 ? [
                    'x1' => round(array_sum(array_column($pts, 'x1')) / $cnt, 2),
                    'x2' => round(array_sum(array_column($pts, 'x2')) / $cnt, 2),
                ] : $c[$k];
                $shift = sqrt(pow($newC[$k]['x1'] - $c[$k]['x1'], 2) + pow($newC[$k]['x2'] - $c[$k]['x2'], 2));
                $maxShift = max($maxShift, $shift);
            }

            $history[] = ['iteration' => $iter, 'centroids' => $c, 'shift' => round($maxShift, 4)];
            if ($maxShift < 0.001) {
                $converged = true;
            }
            $c = $newC;
        }

        // Rank clusters by centroid score to assign labels
        $scores = [];
        for ($k = 0; $k < 3; $k++) {
            $scores[$k] = ($c[$k]['x1'] * 2) + $c[$k]['x2'];
        }
        arsort($scores);
        $keys = array_keys($scores);
        $labels = [$keys[0] => 'Sangat Laku', $keys[1] => 'Laku', $keys[2] => 'Kurang Laku'];

        foreach ($dataset as &$item) {
            $item['cluster_label'] = $labels[$item['cluster']];
        }
        unset($item);

        return DB::transaction(function () use ($start, $end, $iter, $userId, $dataset, $c, $labels, $history) {
            $analisis = ClusteringAnalisis::create([
                'tanggal_proses' => Carbon::now(),
                'periode_mulai' => $start->toDateString(),
                'periode_selesai' => $end->toDateString(),
                'jumlah_iterasi' => $iter,
                'dibuat_oleh' => $userId,
            ]);

            foreach ($dataset as $row) {
                ClusteringDetail::create([
                    'id_analisis' => $analisis->id_analisis,
                    'id_produk' => $row['id_produk'],
                    'total_terjual' => $row['x1'],
                    'frekuensi_transaksi' => $row['x2'],
                    'cluster_kategori' => $row['cluster_label'],
                ]);
            }

            return [
                'analisis' => $analisis,
                'dataset' => $dataset,
                'centroids' => $c,
                'labels' => $labels,
                'iterations' => $iter,
                'history' => $history,
                'periode_mulai' => $start->format('d/m/Y'),
                'periode_selesai' => $end->format('d/m/Y'),
            ];
        });
    }
}
