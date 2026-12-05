@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">🛒 Keranjang Belanja</h4>

    @if(empty($cart))
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <h5 class="fw-bold">Keranjang Masih Kosong</h5>
            <p class="text-muted small">Pilih aneka donat lumer dan kue favorit Anda.</p>
            <div><a href="{{ route('katalog') }}" class="btn btn-sr-primary rounded-pill px-4 mt-2">Mulai Belanja</a></div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-3">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th class="ps-3">Produk</th>
                                <th>Harga</th>
                                <th style="width: 80px;">Qty</th>
                                <th>Subtotal</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                                <tr>
                                    <td class="ps-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item['gambar'] }}" alt="{{ $item['nama_produk'] }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            <div>
                                                <div class="fw-bold small">{{ $item['nama_produk'] }}</div>
                                                <small class="text-muted">{{ $item['berat_gram'] }}g</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="small">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id_produk" value="{{ $item['id_produk'] }}">
                                            <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="{{ $item['stok'] }}" class="form-control form-control-sm text-center" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="fw-bold text-danger small">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                                    <td class="text-center pe-3">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id_produk" value="{{ $item['id_produk'] }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('katalog') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Tambah Menu Lain</a>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Kosongkan keranjang?')">Kosongkan</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h6 class="fw-bold mb-3">Ringkasan Belanja</h6>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Total Jumlah</span>
                        <span>{{ $totalItem }} item</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Total Berat</span>
                        <span>{{ number_format($totalBerat, 0, ',', '.') }} gram</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold">Subtotal</span>
                        <span class="fw-bold text-danger fs-5">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn btn-sr-primary w-100 py-2 rounded-pill fw-bold">Lanjut ke Checkout &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sr-primary w-100 py-2 rounded-pill fw-bold">Masuk untuk Checkout</a>
                    @endauth
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
