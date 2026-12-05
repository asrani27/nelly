@extends('layouts.manager')

@section('title', 'Hasil Analisis K-Means')
@section('page_title', 'Hasil Pemrosesan Klaster Produk K-Means')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Analisis K-Means Berhasil Dijalankan!</h5>
        <div class="text-muted small">Periode Data Penjualan: <strong>{{ $result['periode_mulai'] }} s/d {{ $result['periode_selesai'] }}</strong></div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('manager.clustering.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Form
        </a>
        <a href="{{ route('manager.laporan.stok_klaster') }}" class="btn btn-warning text-dark btn-sm rounded-pill fw-bold">
            <i class="bi bi-printer me-1"></i> Cetak Laporan Klaster
        </a>
    </div>
</div>

<!-- Convergence & Centroid Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-info">
            <div class="text-muted small">Jumlah Iterasi Konvergen</div>
            <h3 class="fw-bold mb-0 text-info">{{ $result['iterations'] }} Iterasi</h3>
            <small class="text-muted">Centroid stabil &lt; 0.001</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-success">
            <div class="text-muted small">Centroid: Sangat Laku</div>
            <h5 class="fw-bold mb-0 text-success">
                Terjual: {{ $result['centroids'][0]['x1'] }} pcs
            </h5>
            <small class="text-muted">Frekuensi: {{ $result['centroids'][0]['x2'] }} kali</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-primary">
            <div class="text-muted small">Centroid: Laku</div>
            <h5 class="fw-bold mb-0 text-primary">
                Terjual: {{ $result['centroids'][1]['x1'] }} pcs
            </h5>
            <small class="text-muted">Frekuensi: {{ $result['centroids'][1]['x2'] }} kali</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-secondary">
            <div class="text-muted small">Centroid: Kurang Laku</div>
            <h5 class="fw-bold mb-0 text-secondary">
                Terjual: {{ $result['centroids'][2]['x1'] }} pcs
            </h5>
            <small class="text-muted">Frekuensi: {{ $result['centroids'][2]['x2'] }} kali</small>
        </div>
    </div>
<!-- Scatter Chart Visual -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-scatter-chart text-primary me-2"></i>Visualisasi Sebaran 2D Produk (K-Means Clustering)</h6>
    <div style="height: 320px;">
        <canvas id="clusteringScatterChart"></canvas>
    </div>
</div>

<!-- Table of Clustered Products -->
<div class="card border-0 shadow-sm rounded-4 bg-white p-4">
    <h6 class="fw-bold mb-3">Tabel Klasifikasi Produk &amp; Rekomendasi Manajerial</h6>
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">X1: Total Terjual</th>
                    <th class="text-center">X2: Frekuensi Order</th>
                    <th>Hasil Klaster</th>
                    <th>Rekomendasi Manajemen Stok Toko</th>
                </tr>
            </thead>
            <tbody>
                @foreach($result['dataset'] as $d)
                    <tr>
                        <td class="ps-3"><code>{{ $d['kode_produk'] }}</code></td>
                        <td class="fw-bold">{{ $d['nama_produk'] }}</td>
                        <td>{{ $d['kategori'] }}</td>
                        <td class="text-center fw-bold">{{ $d['x1'] }} pcs</td>
                        <td class="text-center">{{ $d['x2'] }} kali</td>
                        <td>
                            @if($d['cluster_label'] === 'Sangat Laku')
                                <span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Sangat Laku</span>
                            @elseif($d['cluster_label'] === 'Laku')
                                <span class="badge bg-primary"><i class="bi bi-graph-up me-1"></i>Laku</span>
                            @else
                                <span class="badge bg-secondary"><i class="bi bi-arrow-down me-1"></i>Kurang Laku</span>
                            @endif
                        </td>
                        <td>
                            @if($d['cluster_label'] === 'Sangat Laku')
                                <small class="text-success"><i class="bi bi-check-circle me-1"></i>Tingkatkan stok bahan baku, pastikan display etalase selalu terisi penuh.</small>
                            @elseif($d['cluster_label'] === 'Laku')
                                <small class="text-primary"><i class="bi bi-info-circle me-1"></i>Pertahankan kuantitas produksi harian standar dan jaga konsistensi rasa.</small>
                            @else
                                <small class="text-muted"><i class="bi bi-tag me-1"></i>Terapkan promo bundling donat atau diskon sore hari untuk hindari sisa stok.</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('clusteringScatterChart').getContext('2d');
    new Chart(ctx, {
        type: 'scatter',
        data: {!! json_encode($chartData) !!},
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { title: { display: true, text: 'X2: Frekuensi Transaksi (Kali)' } },
                y: { title: { display: true, text: 'X1: Total Kuantiti Terjual (Pcs)' } }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const raw = ctx.raw;
                            return raw.label + ' [' + ctx.dataset.label + '] (Freq: ' + raw.x + 'x, Terjual: ' + raw.y + ' pcs)';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush

</div>
@endsection
