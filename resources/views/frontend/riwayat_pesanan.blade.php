@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - Toko Kue Sari Rasa')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pesanan Saya</h4>
            <small class="text-muted">Pantau status pemesanan kue dan donat Anda secara realtime</small>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-sr-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Pesan Lagi
        </a>
    </div>

    @if($pesanan->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="fs-1 text-muted mb-2">📦</div>
            <h5 class="fw-bold">Belum Ada Riwayat Pesanan</h5>
            <p class="text-muted small">Anda belum melakukan pemesanan apapun. Mari jelajahi menu lezat kami!</p>
            <div><a href="{{ route('katalog') }}" class="btn btn-sr-primary rounded-pill px-4 mt-2">Buka Katalog</a></div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th class="ps-4">No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Item Pesanan</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan as $p)
                            <tr>
                                <td class="ps-4">
                                    <code class="fw-bold">{{ $p->nomor_pesanan }}</code>
                                    @if($p->nomor_resi)
                                        <div class="small text-muted" style="font-size: 11px;">Resi: {{ $p->nomor_resi }}</div>
                                    @endif
                                </td>
                                <td class="small">{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="small fw-semibold">
                                        {{ $p->detailPesanan->pluck('produk.nama_produk')->filter()->implode(', ') }}
                                    </div>
                                    <small class="text-muted" style="font-size: 11px;">{{ $p->detailPesanan->sum('jumlah') }} item &bull; Wilayah: {{ $p->wilayah?->kecamatan ?? '-' }}</small>
                                </td>
                                <td class="fw-bold text-danger">{{ $p->total_bayar_rupiah }}</td>
                                <td>{!! $p->status_badge !!}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('pesanan.detail', $p->nomor_pesanan) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Lihat Invoice / Bayar
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $pesanan->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
