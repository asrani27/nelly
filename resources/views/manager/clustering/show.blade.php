@extends('layouts.manager')

@section('title', 'Detail Analisis #' . $analisis->id_analisis)
@section('page_title', 'Detail Analisis K-Means #' . $analisis->id_analisis)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Hasil Klaster Periode: {{ $analisis->periode_mulai->format('d/m/Y') }} &mdash; {{ $analisis->periode_selesai->format('d/m/Y') }}</h5>
        <small class="text-muted">Diproses pada {{ $analisis->tanggal_proses->format('d/m/Y H:i') }} oleh {{ $analisis->user?->nama_lengkap }} (Konvergen dalam {{ $analisis->jumlah_iterasi }} iterasi)</small>
    </div>
    <a href="{{ route('manager.clustering.history') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-scatter-chart text-primary me-2"></i>Visualisasi Sebaran 2D Produk</h6>
    <div style="height: 300px;">
        <canvas id="showScatterChart"></canvas>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white p-4">
    <h6 class="fw-bold mb-3">Tabel Hasil Klaster Produk</h6>
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">X1 (Total Terjual)</th>
                    <th class="text-center">X2 (Frekuensi)</th>
                    <th>Hasil Klaster</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analisis->clusteringDetail as $d)
                    <tr>
                        <td class="ps-3"><code>{{ $d->produk?->kode_produk }}</code></td>
                        <td class="fw-bold">{{ $d->produk?->nama_produk }}</td>
                        <td>{{ $d->produk?->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="text-center fw-bold">{{ $d->total_terjual }} pcs</td>
                        <td class="text-center">{{ $d->frekuensi_transaksi }}x</td>
                        <td>{!! $d->cluster_badge !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('showScatterChart').getContext('2d');
    new Chart(ctx, {
        type: 'scatter',
        data: {!! json_encode($chartData) !!},
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { title: { display: true, text: 'X2: Frekuensi Transaksi' } },
                y: { title: { display: true, text: 'X1: Total Terjual (Pcs)' } }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.raw.label + ' [' + ctx.dataset.label + '] (Freq: ' + ctx.raw.x + 'x, Qty: ' + ctx.raw.y + ' pcs)'
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
