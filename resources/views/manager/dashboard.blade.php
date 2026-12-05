@extends('layouts.manager')

@section('title', 'Dashboard Analytics')
@section('page_title', 'Dashboard Analytics & Bisnis')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-success">
            <div class="text-muted small">Omset Hari Ini</div>
            <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($omsetHariIni, 0, ',', '.') }}</h4>
            <small class="text-muted" style="font-size: 11px;">Transaksi sukses hari ini</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-primary">
            <div class="text-muted small">Omset Bulan Ini</div>
            <h4 class="fw-bold mb-0 text-primary">Rp {{ number_format($omsetBulanIni, 0, ',', '.') }}</h4>
            <small class="text-muted" style="font-size: 11px;">Bulan berjalan</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-warning">
            <div class="text-muted small">Total Pendapatan (All-Time)</div>
            <h4 class="fw-bold mb-0 text-dark">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h4>
            <small class="text-muted" style="font-size: 11px;">Dari {{ $totalTransaksiSelesai }} transaksi</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-info">
            <div class="text-muted small">Rata-rata Transaksi</div>
            <h4 class="fw-bold mb-0 text-info">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</h4>
            <small class="text-muted" style="font-size: 11px;">Average Order Value</small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up text-primary me-2"></i>Tren Penjualan 14 Hari Terakhir</h6>
            <div style="height: 250px;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart text-warning me-2"></i>Distribusi Status</h6>
            <div style="height: 220px;" class="d-flex align-items-center justify-content-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
            <h6 class="fw-bold mb-3">Top 5 Produk Paling Laris</h6>
            <table class="table table-sm align-middle mb-0 small">
                <thead class="table-light">
                    <tr><th>#</th><th>Produk</th><th class="text-end">Total Terjual</th></tr>
                </thead>
                <tbody>
                    @forelse($topProduk as $idx => $tp)
                        <tr>
                            <td>#{{ $idx + 1 }}</td>
                            <td class="fw-bold">{{ $tp->nama_produk }}</td>
                            <td class="text-end fw-bold text-success">{{ $tp->total_qty }} pcs</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 p-4 text-white" style="background: #0f172a;">
            <h5 class="fw-bold text-warning mb-2">Data Mining K-Means</h5>
            <p class="small text-secondary mb-3">
                Kelompokkan produk menjadi 3 klaster (Sangat Laku, Laku, Kurang Laku) berdasarkan $X_1$ (total terjual) &amp; $X_2$ (frekuensi transaksi).
            </p>
            <a href="{{ route('manager.clustering.index') }}" class="btn btn-warning text-dark fw-bold rounded-pill w-100 py-2">
                Buka Modul K-Means &rarr;
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('salesTrendChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Omset (Rp)',
                data: {!! json_encode($chartValues) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.35,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const statusData = {!! json_encode($statusPesanan) !!};
    new Chart(document.getElementById('statusChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: ['#ffc107', '#0dcaf0', '#0d6efd', '#17a2b8', '#198754', '#dc3545'],
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endpush
