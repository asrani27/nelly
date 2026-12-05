@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Kasir & Operasional Toko')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-warning">
            <div class="text-muted small">Menunggu Bayar</div>
            <h3 class="fw-bold mb-0 text-warning">{{ $stats['pesanan_baru'] }}</h3>
            <a href="{{ route('admin.pesanan.index', ['status' => 'pending']) }}" class="small text-decoration-none mt-1 d-block">Lihat &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-info">
            <div class="text-muted small">Perlu Verifikasi</div>
            <h3 class="fw-bold mb-0 text-info">{{ $stats['menunggu_verifikasi'] }}</h3>
            <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="small text-decoration-none mt-1 d-block">Verifikasi &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-primary">
            <div class="text-muted small">Perlu Dikemas</div>
            <h3 class="fw-bold mb-0 text-primary">{{ $stats['diproses'] }}</h3>
            <a href="{{ route('admin.pesanan.index', ['status' => 'diproses']) }}" class="small text-decoration-none mt-1 d-block">Kemas &rarr;</a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat p-3 bg-white border-start border-4 border-success">
            <div class="text-muted small">Sedang Dikirim</div>
            <h3 class="fw-bold mb-0 text-success">{{ $stats['dikirim'] }}</h3>
            <a href="{{ route('admin.pesanan.index', ['status' => 'dikirim']) }}" class="small text-decoration-none mt-1 d-block">Kurir &rarr;</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="fw-bold mb-0">Pesanan Aktif Terbaru</h6>
                <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesananMenunggu as $p)
                            <tr>
                                <td class="ps-3">
                                    <code>{{ $p->nomor_pesanan }}</code>
                                    <div class="text-muted" style="font-size: 11px;">{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>{{ $p->user?->nama_lengkap ?? 'Pelanggan' }}</td>
                                <td class="fw-bold text-danger">{{ $p->total_bayar_rupiah }}</td>
                                <td>{!! $p->status_badge !!}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.pesanan.show', $p->id_pesanan) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada pesanan aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0">Bukti Transfer Masuk</h6>
            </div>
            <div class="p-3">
                @forelse($verifikasiTerbaru as $v)
                    <div class="p-2 mb-2 border rounded bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <code class="fw-bold">{{ $v->pesanan?->nomor_pesanan }}</code>
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        </div>
                        <div class="small fw-semibold">{{ $v->nama_pengirim }}</div>
                        <div class="small text-danger fw-bold">{{ $v->jumlah_transfer_rupiah }}</div>
                        <div class="mt-2 text-end">
                            <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-sm btn-info text-white py-0 px-2 small">Periksa &rarr;</a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">Tidak ada bukti pembayaran menunggu.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
