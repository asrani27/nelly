@extends('layouts.app')

@section('title', 'Beranda - Toko Kue Sari Rasa Donut & Bakery')

@section('content')
<section class="py-5 hero-banner">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="bi bi-fire text-danger me-1"></i> Fresh From The Oven
                </span>
                <h1 class="display-5 fw-bold text-dark lh-sm mb-3">
                    Donat Empuk &amp; Bakery di <span style="color: var(--sr-primary);">Banjarbaru</span>
                </h1>
                <p class="text-muted mb-4">
                    Sari Rasa menyajikan donat lumer premium, roti lembut, bolu legit, dan tart ulang tahun dibuat segar setiap hari di Landasan Ulin Utara.
                </p>
                <div class="d-flex gap-2">
                    <a href="{{ route('katalog') }}" class="btn btn-sr-primary btn-lg rounded-pill px-4 shadow">
                        <i class="bi bi-basket-fill me-1"></i> Belanja Sekarang
                    </a>
                    <a href="#tentang-kami" class="btn btn-outline-dark btn-lg rounded-pill px-4">Tentang Kami</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="p-3 bg-white rounded-4 shadow border border-warning-subtle">
                    <img src="{{ asset('storage/products/donat-coklat-lumer.svg') }}" alt="Donat Sari Rasa" class="img-fluid rounded-3" style="max-height: 250px;">
                    <div class="mt-2 fw-bold text-dark small">⭐ Donat Coklat Lumer Keju Favorit Banjarbaru</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 bg-white border-bottom text-center">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="fs-2 text-warning mb-1"><i class="bi bi-clock-history"></i></div>
                <h6 class="fw-bold mb-1">Selalu Fresh</h6>
                <p class="text-muted small mb-0">Dipanggang setiap pagi tanpa pengawet.</p>
            </div>
            <div class="col-md-4">
                <div class="fs-2 text-success mb-1"><i class="bi bi-patch-check"></i></div>
                <h6 class="fw-bold mb-1">100% Halal</h6>
                <p class="text-muted small mb-0">Bahan bersertifikat halal dan higienis.</p>
            </div>
            <div class="col-md-4">
                <div class="fs-2 text-danger mb-1"><i class="bi bi-truck"></i></div>
                <h6 class="fw-bold mb-1">Antar Wilayah Banjarbaru</h6>
                <p class="text-muted small mb-0">Kurir mengantar cepat sampai ke tujuan.</p>
            </div>
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-warning fw-bold text-uppercase small">Menu</span>
                <h4 class="fw-bold text-dark mb-0">Kategori Kue</h4>
            </div>
            <a href="{{ route('katalog') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Semua Menu &rarr;</a>
        </div>
        <div class="row g-3">
            @foreach($kategori as $cat)
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('katalog', ['kategori' => $cat->slug]) }}" class="card text-center p-3 text-decoration-none border h-100 product-card">
                        <div class="fs-2 mb-1">🍩</div>
                        <h6 class="fw-bold text-dark mb-1 small">{{ $cat->nama_kategori }}</h6>
                        <small class="text-muted" style="font-size: 11px;">{{ $cat->produk_count }} Produk</small>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5 bg-light border-top border-bottom">
    <div class="container">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-dark">Rekomendasi Spesial</h4>
            <p class="text-muted small">Paling digemari pelanggan Sari Rasa</p>
        </div>
        <div class="row g-3">
            @foreach($produkUnggulan as $p)
                <div class="col-6 col-md-3">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="card-img-wrap position-relative">
                            <img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}">
                            <span class="position-absolute top-0 start-0 m-2 badge bg-success">Stok: {{ $p->stok }}</span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <small class="text-muted mb-1" style="font-size: 11px;">{{ $p->kategori?->nama_kategori }}</small>
                            <h6 class="fw-bold text-dark mb-2 small">{{ $p->nama_produk }}</h6>
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger">{{ $p->harga_rupiah }}</span>
                                <a href="{{ route('produk.detail', $p->id_produk) }}" class="btn btn-sm btn-sr-outline rounded-pill px-3">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="tentang-kami" class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="badge bg-secondary mb-2">Tentang Toko</span>
                <h4 class="fw-bold text-dark mb-3">Toko Kue Sari Rasa Donut &amp; Bakery</h4>
                <p class="text-muted small">
                    Berlokasi di <strong>Landasan Ulin Utara, Banjarbaru</strong>, Toko Kue Sari Rasa menyajikan aneka donat lezat, roti bun empuk, brownies, dan kue tart ulang tahun setiap hari.
                </p>
            </div>
            <div class="col-lg-6" id="kontak-lokasi">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h6 class="fw-bold mb-2 text-danger"><i class="bi bi-geo-alt-fill me-1"></i> Lokasi Toko:</h6>
                    <p class="small mb-2">Jl. Ahmad Yani Km. 21, Kel. Landasan Ulin Utara, Kec. Liang Anggang, Kota Banjarbaru, Kalsel</p>
                    <p class="small mb-3"><strong>Buka:</strong> Setiap Hari 07.00 - 21.00 WITA | <strong>WA:</strong> 0812-5555-8899</p>
                    <a href="{{ route('katalog') }}" class="btn btn-sr-primary rounded-pill w-100 py-2">
                        <i class="bi bi-bag-check me-1"></i> Buka Katalog Online
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

        </div>
    </div>
</section>
@endsection
