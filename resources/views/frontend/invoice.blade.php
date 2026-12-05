@extends('layouts.app')

@section('title', 'Invoice ' . $pesanan->nomor_pesanan . ' - Toko Kue Sari Rasa')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Invoice Pemesanan</h4>
            <div class="text-muted small">Nomor: <code>{{ $pesanan->nomor_pesanan }}</code></div>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="bi bi-printer me-1"></i> Cetak Invoice
            </button>
            <a href="{{ route('pesanan.riwayat') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                <i class="bi bi-list-ul me-1"></i> Riwayat Pesanan
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <span class="fs-4 fw-bold text-dark">🍩 SARI RASA BAKERY</span>
                        <div class="text-muted small">Landasan Ulin Utara, Banjarbaru</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted mb-1">Status:</div>
                        {!! $pesanan->status_badge !!}
                    </div>
                </div>

                <div class="row g-3 small mb-4">
                    <div class="col-6">
                        <strong class="text-muted d-block">Tanggal Transaksi:</strong>
                        <span>{{ $pesanan->tgl_pesanan->format('d/m/Y H:i') }} WITA</span>
                    </div>
                    <div class="col-6">
                        <strong class="text-muted d-block">Penerima &amp; Telepon:</strong>
                        <span>{{ $pesanan->user?->nama_lengkap }} ({{ $pesanan->telepon_penerima }})</span>
                    </div>
                    <div class="col-12">
                        <strong class="text-muted d-block">Alamat Pengiriman:</strong>
                        <span>{{ $pesanan->alamat_tujuan }} (Kec. {{ $pesanan->wilayah?->kecamatan ?? '-' }})</span>
                    </div>
                    @if($pesanan->nomor_resi)
                        <div class="col-12 bg-light p-2 rounded">
                            <strong class="text-primary">Kurir:</strong> Resi: <code>{{ $pesanan->nomor_resi }}</code>
                            @if($pesanan->catatan_kurir) - {{ $pesanan->catatan_kurir }} @endif
                        </div>
                    @endif
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanan->detailPesanan as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold small">{{ $item->produk?->nama_produk ?? 'Produk' }}</div>
                                        <small class="text-muted">{{ $item->produk?->kode_produk }}</small>
                                    </td>
                                    <td class="text-center small">{{ $item->harga_satuan_rupiah }}</td>
                                    <td class="text-center small">{{ $item->jumlah }}</td>
                                    <td class="text-end fw-semibold small">{{ $item->subtotal_rupiah }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end small">Subtotal Produk:</th>
                                <th class="text-end small">{{ $pesanan->total_harga_produk_rupiah }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end small">Ongkos Kirim:</th>
                                <th class="text-end small">{{ $pesanan->ongkir_rupiah }}</th>
                            </tr>
                            <tr class="table-warning">
                                <th colspan="3" class="text-end fs-6">Total Pembayaran:</th>
                                <th class="text-end fs-6 text-danger">{{ $pesanan->total_bayar_rupiah }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($pesanan->status_pesanan === 'dikirim')
                    <form action="{{ route('pesanan.selesai', $pesanan->nomor_pesanan) }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold" onclick="return confirm('Konfirmasi pesanan diterima?')">
                            <i class="bi bi-check-circle me-1"></i> Konfirmasi Pesanan Sudah Diterima
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            @include('frontend.partials.payment_box')
        </div>
    </div>
</div>
@endsection
