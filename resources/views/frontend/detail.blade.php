@extends('layouts.app')

@section('title', $produk->nama_produk . ' - Toko Kue Sari Rasa')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog') }}" class="text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item active">{{ $produk->nama_produk }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-5">
        <div class="row g-4 align-items-center">
            <div class="col-md-5 text-center">
                <div class="p-3 bg-light rounded-4 border">
                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="img-fluid rounded-3" style="max-height: 320px; width: 100%; object-fit: contain;">
                </div>
            </div>
            <div class="col-md-7">
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill mb-2">
                    {{ $produk->kategori?->nama_kategori }}
                </span>
                <h3 class="fw-bold text-dark mb-2">{{ $produk->nama_produk }}</h3>
                <div class="text-muted small mb-3">Kode Produk: <code>{{ $produk->kode_produk }}</code></div>

                <div class="d-flex align-items-baseline gap-3 mb-4">
                    <h2 class="fw-bold text-danger mb-0">{{ $produk->harga_rupiah }}</h2>
                    <span class="badge {{ $produk->stok > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                        {{ $produk->stok > 0 ? 'Stok Tersedia: ' . $produk->stok . ' item' : 'Stok Habis' }}
                    </span>
                </div>

                <div class="p-3 bg-light rounded-3 mb-4">
                    <div class="row g-2 small">
                        <div class="col-6"><strong>Berat Produk:</strong> {{ $produk->berat_gram }} gram</div>
                        <div class="col-6"><strong>Status:</strong> <span class="badge bg-primary">{{ ucfirst($produk->status) }}</span></div>
                    </div>
                </div>

                <p class="text-muted mb-4">{{ $produk->deskripsi ?? 'Kue dan donat segar pilihan dibuat dengan resep istimewa Sari Rasa Bakery Banjarbaru.' }}</p>

                @if($produk->stok > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="d-flex align-items-center gap-3">
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                        <div style="width: 120px;">
                            <label class="form-label small fw-bold mb-1">Jumlah</label>
                            <input type="number" name="jumlah" value="1" min="1" max="{{ $produk->stok }}" class="form-control text-center" required>
                        </div>
                        <div class="flex-grow-1 pt-4">
                            <button type="submit" class="btn btn-sr-primary btn-lg rounded-pill px-4 w-100 shadow-sm">
                                <i class="bi bi-cart-plus-fill me-2"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-circle me-1"></i> Maaf, produk ini sedang habis stok. Silakan cek produk lezat lainnya.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($terkait->isNotEmpty())
        <h5 class="fw-bold text-dark mb-3">Menu Terkait Lainnya</h5>
        <div class="row g-3">
            @foreach($terkait as $t)
                <div class="col-6 col-md-3">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="card-img-wrap">
                            <img src="{{ $t->gambar_url }}" alt="{{ $t->nama_produk }}">
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark small mb-1">{{ $t->nama_produk }}</h6>
                            <div class="fw-bold text-danger small mb-2">{{ $t->harga_rupiah }}</div>
                            <a href="{{ route('produk.detail', $t->id_produk) }}" class="btn btn-sm btn-outline-secondary w-100">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
