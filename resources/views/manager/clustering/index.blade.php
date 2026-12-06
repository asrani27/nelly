@extends('layouts.manager')

@section('title', 'Modul K-Means Clustering')
@section('page_title', 'Segmentasi Produk dengan Algoritma K-Means')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <h5 class="fw-bold mb-2">Konsep Algoritma K-Means</h5>
            <p class="text-muted small mb-2">
                Modul ini mengevaluasi transaksi penjualan untuk membagi produk ke dalam 3 kelompok:
                <span class="badge bg-success">Sangat Laku</span>, <span class="badge bg-primary">Laku</span>, <span
                    class="badge bg-secondary">Kurang Laku</span>.
            </p>
            <div class="row g-2 small">
                <div class="col-6">
                    <div class="p-2 border rounded bg-light"><strong>X1: Total Terjual</strong> (kuantiti pcs)</div>
                </div>
                <div class="col-6">
                    <div class="p-2 border rounded bg-light"><strong>X2: Frekuensi Transaksi</strong> (jumlah order
                        unik)</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-center border-start">
            {{-- <div class="small text-muted mb-1">Rumus Jarak Euclidean:</div>
            <code>d = √((X₁ - C₁)² + (X₂ - C₂)²)</code> --}}
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <h6 class="fw-bold mb-3">Pilih Rentang Periode Evaluasi Penjualan</h6>
    <form action="{{ route('manager.clustering.process') }}" method="POST">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="periode_mulai" class="form-control"
                    value="{{ old('periode_mulai', $defaultMulai) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Selesai</label>
                <input type="date" name="periode_selesai" class="form-control"
                    value="{{ old('periode_selesai', $defaultSelesai) }}" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-warning text-dark fw-bold w-100 py-2 rounded-pill">
                    <i class="bi bi-play-fill fs-5 align-middle"></i> Jalankan Klaster K-Means
                </button>
            </div>
        </div>
    </form>
</div>

@if($latestAnalisis)
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-0">Hasil Analisis Terakhir (#{{ $latestAnalisis->id_analisis }})</h6>
            <small class="text-muted">Periode: {{ $latestAnalisis->periode_mulai->format('d/m/Y') }} s/d {{
                $latestAnalisis->periode_selesai->format('d/m/Y') }}</small>
        </div>
        <a href="{{ route('manager.clustering.show', $latestAnalisis->id_analisis) }}"
            class="btn btn-sm btn-outline-primary rounded-pill">Lihat Detail &rarr;</a>
    </div>

    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <div style="height: 260px;">
                <canvas id="previewScatterChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="table-responsive" style="max-height: 260px; overflow-y: auto;">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">X1 (Terjual)</th>
                            <th class="text-center">X2 (Freq)</th>
                            <th>Klaster</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestAnalisis->clusteringDetail as $det)
                        <tr>
                            <td>{{ $det->produk?->nama_produk }}</td>
                            <td class="text-center fw-bold">{{ $det->total_terjual }}</td>
                            <td class="text-center">{{ $det->frekuensi_transaksi }}</td>
                            <td>{!! $det->cluster_badge !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if(isset($chartData))
<script>
    new Chart(document.getElementById('previewScatterChart').getContext('2d'), {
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
                        label: ctx => ctx.raw.label + ' (Freq: ' + ctx.raw.x + ', Qty: ' + ctx.raw.y + ')'
                    }
                }
            }
        }
    });
</script>
@endif
@endpush