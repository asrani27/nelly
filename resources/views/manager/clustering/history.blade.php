@extends('layouts.manager')

@section('title', 'Riwayat Analisis K-Means')
@section('page_title', 'Riwayat Riwayat Analisis K-Means')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>Daftar eksekusi data mining K-Means yang pernah diproses oleh Manager</div>
    <a href="{{ route('manager.clustering.index') }}" class="btn btn-warning text-dark btn-sm rounded-pill px-3 fw-bold">
        <i class="bi bi-play-circle-fill me-1"></i> Proses Analisis Baru
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Waktu Proses</th>
                    <th>Periode Data Penjualan</th>
                    <th>Jumlah Iterasi</th>
                    <th>Produk Dievaluasi</th>
                    <th>Diproses Oleh</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                    <tr>
                        <td class="ps-3"><code>#{{ $r->id_analisis }}</code></td>
                        <td>{{ $r->tanggal_proses->format('d/m/Y H:i') }} WITA</td>
                        <td class="fw-bold">
                            {{ $r->periode_mulai->format('d/m/Y') }} &mdash; {{ $r->periode_selesai->format('d/m/Y') }}
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $r->jumlah_iterasi }} Iterasi</span></td>
                        <td>{{ $r->clustering_detail_count }} Produk</td>
                        <td>{{ $r->user?->nama_lengkap ?? 'Manager' }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('manager.clustering.show', $r->id_analisis) }}" class="btn btn-sm btn-outline-primary px-3">
                                Lihat Hasil &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat analisis K-Means.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $riwayat->links('pagination::bootstrap-5') }}
</div>
@endsection
