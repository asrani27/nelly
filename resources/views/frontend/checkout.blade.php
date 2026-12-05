@extends('layouts.app')

@section('title', 'Checkout Pesanan - Toko Kue Sari Rasa')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">Checkout Pesanan</h4>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-3">
                    <h6 class="fw-bold mb-3 text-primary">Data Penerima &amp; Alamat</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Pemesan</label>
                        <input type="text" class="form-control" value="{{ $user->nama_lengkap }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon_penerima" class="form-control" value="{{ old('telepon_penerima', $user->telepon) }}" placeholder="0852xxxxxxxx" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Wilayah Pengiriman (Pilih untuk Hitung Ongkir)</label>
                        <select name="id_wilayah" id="wilayahSelect" class="form-select" required onchange="updateTotal()">
                            <option value="" data-ongkir="0">-- Pilih Wilayah --</option>
                            @foreach($wilayah as $w)
                                <option value="{{ $w->id_wilayah }}" data-ongkir="{{ $w->tarif_ongkir }}" {{ old('id_wilayah') == $w->id_wilayah ? 'selected' : '' }}>
                                    {{ $w->kecamatan }} (Ongkir: {{ $w->tarif_rupiah }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Lengkap Tujuan</label>
                        <textarea name="alamat_tujuan" rows="3" class="form-control" placeholder="Nama jalan, RT/RW, nomor rumah" required>{{ old('alamat_tujuan', $user->alamat) }}</textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Catatan Pesanan (Opsional)</label>
                        <textarea name="catatan_pesanan" rows="2" class="form-control" placeholder="Permintaan khusus / tulisan kue">{{ old('catatan_pesanan') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h6 class="fw-bold mb-3">Rincian Pembayaran</h6>
                    <div class="list-group list-group-flush mb-3">
                        @foreach($cart as $item)
                            <div class="list-group-item px-0 py-2 d-flex justify-content-between">
                                <div>
                                    <div class="small fw-semibold">{{ $item['nama_produk'] }}</div>
                                    <small class="text-muted">{{ $item['jumlah'] }} &times; Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                                </div>
                                <span class="small fw-bold">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Ongkir Kurir</span>
                        <span class="fw-bold text-primary" id="ongkirText">Pilih Wilayah</span>
                    </div>

                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold">Total Tagihan</span>
                        <span class="fw-bold text-danger fs-4" id="totalBayarText">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn btn-sr-primary w-100 py-3 rounded-pill fw-bold">
                        <i class="bi bi-bag-check-fill me-1"></i> Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const subtotal = {{ (float) $subtotal }};
    function updateTotal() {
        const select = document.getElementById('wilayahSelect');
        const opt = select.options[select.selectedIndex];
        const ongkir = parseFloat(opt.getAttribute('data-ongkir')) || 0;
        document.getElementById('ongkirText').innerText = 'Rp ' + ongkir.toLocaleString('id-ID');
        document.getElementById('totalBayarText').innerText = 'Rp ' + (subtotal + ongkir).toLocaleString('id-ID');
    }
    document.addEventListener('DOMContentLoaded', updateTotal);
</script>
@endpush
