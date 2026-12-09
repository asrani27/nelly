@extends('layouts.admin')

@section('title', 'Kelola Pesanan ' . $pesanan->nomor_pesanan)
@section('page_title', 'Detail Pesanan: ' . $pesanan->nomor_pesanan)

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div>
                    <h5 class="fw-bold mb-0"><code>{{ $pesanan->nomor_pesanan }}</code></h5>
                    <div class="text-muted small">Waktu: {{ $pesanan->tgl_pesanan->format('d/m/Y H:i') }} WITA</div>
                </div>
                <div>{!! $pesanan->status_badge !!}</div>
            </div>

            <div class="row g-3 small mb-4">
                <div class="col-md-6">
                    <strong class="text-muted d-block">Pembeli:</strong>
                    <div>
                        {{ $pesanan->nama_pembeli_label }}
                        @if($pesanan->user?->email)
                            ({{ $pesanan->user->email }})
                        @endif
                    </div>
                    <div>WA: <strong>{{ $pesanan->telepon_penerima }}</strong></div>
                </div>
                <div class="col-md-6">
                    <strong class="text-muted d-block">{{ $pesanan->isOffline() ? 'Jenis Transaksi:' : 'Alamat Kirim:' }}</strong>
                    <div>{{ $pesanan->alamat_tujuan }}</div>
                    @if(! $pesanan->isOffline())
                        <div>Kec. {{ $pesanan->wilayah?->kecamatan ?? '-' }}</div>
                    @endif
                </div>
                @if($pesanan->catatan_pesanan)
                    <div class="col-12 bg-light p-2 rounded">
                        <strong>Catatan Pembeli:</strong> {{ $pesanan->catatan_pesanan }}
                    </div>
                @endif
            </div>

            <h6 class="fw-bold mb-2">Item Produk Pesanan</h6>
            <div class="table-responsive mb-3">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light">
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
                                <td>{{ $item->produk?->nama_produk ?? 'Produk' }}</td>
                                <td class="text-center">{{ $item->harga_satuan_rupiah }}</td>
                                <td class="text-center">{{ $item->jumlah }}</td>
                                <td class="text-end fw-bold">{{ $item->subtotal_rupiah }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Subtotal:</th>
                            <th class="text-end">{{ $pesanan->total_harga_produk_rupiah }}</th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">Ongkos Kirim:</th>
                            <th class="text-end">{{ $pesanan->ongkir_rupiah }}</th>
                        </tr>
                        <tr class="table-warning">
                            <th colspan="3" class="text-end fs-6">Total Tagihan:</th>
                            <th class="text-end fs-6 text-danger">{{ $pesanan->total_bayar_rupiah }}</th>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-arrow-repeat text-primary me-1"></i> Perbarui Status Pesanan</h6>
            <form action="{{ route('admin.pesanan.status', $pesanan->id_pesanan) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Saat Ini</label>
                    <select name="status_pesanan" class="form-select form-select-sm" required>
                        <option value="pending" {{ $pesanan->status_pesanan === 'pending' ? 'selected' : '' }}>Pending (Menunggu Bayar)</option>
                        <option value="menunggu_verifikasi" {{ $pesanan->status_pesanan === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="diproses" {{ $pesanan->status_pesanan === 'diproses' ? 'selected' : '' }}>Diproses (Kemas Kue)</option>
                        <option value="dikirim" {{ $pesanan->status_pesanan === 'dikirim' ? 'selected' : '' }}>Dikirim (Kurir)</option>
                        <option value="selesai" {{ $pesanan->status_pesanan === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ $pesanan->status_pesanan === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan (Kembalikan Stok)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Resi / Kurir</label>
                    <input type="text" name="nomor_resi" class="form-control form-control-sm" value="{{ old('nomor_resi', $pesanan->nomor_resi) }}" placeholder="Contoh: RESI-SR-0044">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan Kurir</label>
                    <textarea name="catatan_kurir" rows="2" class="form-control form-control-sm" placeholder="Nama kurir & jam kirim">{{ old('catatan_kurir', $pesanan->catatan_kurir) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill py-2 fw-semibold">
                    Simpan Perubahan Status
                </button>
            </form>
        </div>

        <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-credit-card text-success me-1"></i> Data Pembayaran</h6>
            @if($pesanan->isOffline())
                <div class="small mb-2"><strong>Kanal:</strong> <span class="badge bg-dark">Kasir / Offline</span></div>
                <div class="small mb-2"><strong>Metode Bayar:</strong> {{ $pesanan->metode_pembayaran_label }}</div>
                <div class="small mb-2"><strong>Uang Diterima:</strong> {{ $pesanan->uang_diterima_rupiah }}</div>
                <div class="small mb-3"><strong>Kembalian:</strong> {{ $pesanan->kembalian_rupiah }}</div>
                <a href="{{ route('admin.kasir.struk', $pesanan->id_pesanan) }}" class="btn btn-sm btn-dark w-100">
                    <i class="bi bi-printer me-1"></i> Cetak Struk Kasir
                </a>
            @elseif($pesanan->konfirmasiPembayaran)
                <div class="small mb-2"><strong>Bank Tujuan:</strong> {{ $pesanan->konfirmasiPembayaran->bank?->nama_bank }}</div>
                <div class="small mb-2"><strong>Pengirim:</strong> {{ $pesanan->konfirmasiPembayaran->nama_pengirim }} ({{ $pesanan->konfirmasiPembayaran->bank_asal }})</div>
                <div class="small mb-2"><strong>Jumlah:</strong> {{ $pesanan->konfirmasiPembayaran->jumlah_transfer_rupiah }}</div>
                <div class="small mb-3"><strong>Status:</strong> {!! $pesanan->konfirmasiPembayaran->status_badge !!}</div>
                @if($pesanan->konfirmasiPembayaran->bukti_transfer_url)
                    <div class="text-center mb-3">
                        <a href="{{ $pesanan->konfirmasiPembayaran->bukti_transfer_url }}" target="_blank">
                            <img src="{{ $pesanan->konfirmasiPembayaran->bukti_transfer_url }}" alt="Bukti" class="img-thumbnail rounded" style="max-height: 130px;">
                        </a>
                    </div>
                @endif
                <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-sm btn-outline-info w-100">Verifikasi di Panel</a>
            @else
                <div class="alert alert-warning py-2 small mb-0">Belum ada bukti bayar diunggah.</div>
            @endif
        </div>
    </div>

                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
