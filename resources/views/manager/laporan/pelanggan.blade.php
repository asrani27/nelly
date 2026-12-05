@extends('layouts.manager')

@section('title', 'Laporan Pelanggan')
@section('page_title', 'Laporan Nilai Belanja Pelanggan (Lifetime Value)')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1">Evaluasi Loyalitas &amp; Nilai Belanja Pelanggan (LTV)</h6>
            <small class="text-muted">Daftar pelanggan diurutkan berdasarkan total akumulasi belanja transaksi selesai</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" class="btn btn-dark btn-sm py-2 px-3">
                <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
            </a>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm py-2 px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 40px;">No</th>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Username / Email</th>
                    <th>No. Telepon / WA</th>
                    <th class="text-center">Transaksi Selesai</th>
                    <th class="text-end pe-4">Total Belanja (LTV)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $idx => $p)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td><code>#{{ $p->id_user }}</code></td>
                        <td class="fw-bold">{{ $p->nama_lengkap }}</td>
                        <td>{{ $p->username }} &bull; {{ $p->email }}</td>
                        <td>{{ $p->telepon ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-primary">{{ $p->total_transaksi }} Transaksi</span>
                        </td>
                        <td class="text-end pe-4 fw-bold text-success fs-6">
                            Rp {{ number_format((float)$p->total_belanja, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
