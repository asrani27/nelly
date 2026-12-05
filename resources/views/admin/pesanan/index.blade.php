@extends('layouts.admin')

@section('title', 'Data Pesanan Masuk')
@section('page_title', 'Manajemen Transaksi & Pesanan')

@section('content')
<!-- Filter Status Tabs -->
<div class="d-flex flex-wrap gap-1 mb-3">
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">
        Semua ({{ $statusCounts['semua'] }})
    </a>
    <a href="{{ route('admin.pesanan.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} rounded-pill">
        Belum Bayar ({{ $statusCounts['pending'] }})
    </a>
    <a href="{{ route('admin.pesanan.index', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-sm {{ request('status') === 'menunggu_verifikasi' ? 'btn-info text-white' : 'btn-outline-info' }} rounded-pill">
        Menunggu Verifikasi ({{ $statusCounts['menunggu_verifikasi'] }})
    </a>
    <a href="{{ route('admin.pesanan.index', ['status' => 'diproses']) }}" class="btn btn-sm {{ request('status') === 'diproses' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
        Diproses ({{ $statusCounts['diproses'] }})
    </a>
    <a href="{{ route('admin.pesanan.index', ['status' => 'dikirim']) }}" class="btn btn-sm {{ request('status') === 'dikirim' ? 'btn-info' : 'btn-outline-info' }} rounded-pill">
        Dikirim ({{ $statusCounts['dikirim'] }})
    </a>
    <a href="{{ route('admin.pesanan.index', ['status' => 'selesai']) }}" class="btn btn-sm {{ request('status') === 'selesai' ? 'btn-success' : 'btn-outline-success' }} rounded-pill">
        Selesai ({{ $statusCounts['selesai'] }})
    </a>
    <a href="{{ route('admin.pesanan.index', ['status' => 'dibatalkan']) }}" class="btn btn-sm {{ request('status') === 'dibatalkan' ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill">
        Dibatalkan ({{ $statusCounts['dibatalkan'] }})
    </a>
</div>

<!-- Search -->
<div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
    <form action="{{ route('admin.pesanan.index') }}" method="GET" class="row g-2">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div class="col-md-10">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nomor pesanan, nama pelanggan, atau no telepon..." value="{{ request('q') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary btn-sm w-100">Cari Pesanan</button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan / Penerima</th>
                    <th>Wilayah Kirim</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $p)
                    <tr>
                        <td class="ps-3">
                            <code class="fw-bold">{{ $p->nomor_pesanan }}</code>
                            @if($p->nomor_resi)
                                <div class="text-muted" style="font-size: 11px;">Resi: {{ $p->nomor_resi }}</div>
                            @endif
                        </td>
                        <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $p->user?->nama_lengkap ?? 'Pelanggan' }}</div>
                            <div class="text-muted" style="font-size: 11px;">{{ $p->telepon_penerima }}</div>
                        </td>
                        <td>
                            <div>{{ $p->wilayah?->kecamatan ?? '-' }}</div>
                            <small class="text-muted" style="font-size: 11px;">Ongkir: {{ $p->ongkir_rupiah }}</small>
                        </td>
                        <td class="fw-bold text-danger">{{ $p->total_bayar_rupiah }}</td>
                        <td>{!! $p->status_badge !!}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.pesanan.show', $p->id_pesanan) }}" class="btn btn-sm btn-outline-primary px-3">
                                Kelola &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $pesanan->links('pagination::bootstrap-5') }}
</div>
@endsection
