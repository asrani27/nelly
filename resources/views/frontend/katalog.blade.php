@extends('layouts.app')

@section('title', 'Katalog Kue & Donat - Toko Kue Sari Rasa Banjarbaru')

@section('content')
<div class="bg-white border-bottom py-3 mb-4">
    <div class="container">
        <h3 class="fw-bold text-dark mb-0">Katalog Kue &amp; Donat</h3>
        <small class="text-muted"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a> &raquo; Katalog Menu Sari Rasa</small>
    </div>
</div>

<div class="container pb-5">
    <div class="card border-0 shadow-sm rounded-3 mb-4 p-3 bg-white">
        <form action="{{ route('katalog') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" placeholder="Cari nama kue, donat, brownies..." value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $cat)
                        <option value="{{ $cat->slug }}" {{ request('kategori') == $cat->slug ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }} ({{ $cat->produk_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">Urutkan</option>
                    <option value="harga_terendah" {{ request('sort') == 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="harga_tertinggi" {{ request('sort') == 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama A - Z</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sr-primary w-100">Cari</button>
                @if(request()->hasAny(['q', 'kategori', 'sort']))
                    <a href="{{ route('katalog') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="row g-3">
        @forelse($produk as $p)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 product-card shadow-sm">
                    <div class="card-img-wrap position-relative">
                        <img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}">
                        <span class="position-absolute top-0 start-0 m-2 badge {{ $p->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $p->stok > 0 ? 'Stok: ' . $p->stok : 'Habis' }}
                        </span>
                        <span class="position-absolute top-0 end-0 m-2 badge bg-light text-dark border">{{ $p->berat_gram }}g</span>
                    </div>

                    <div class="card-body p-3 d-flex flex-column">
                        <small class="text-muted mb-1" style="font-size: 11px;">{{ $p->kategori?->nama_kategori }}</small>
                        <h6 class="fw-bold text-dark mb-1 small">{{ $p->nama_produk }}</h6>
                        <div class="mt-auto pt-2">
                            <div class="fw-bold text-danger mb-2">{{ $p->harga_rupiah }}</div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('produk.detail', $p->id_produk) }}" class="btn btn-sm btn-outline-secondary flex-grow-1">Detail</a>
                                @if($p->stok > 0)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
                                        <input type="hidden" name="jumlah" value="1">
                                        <button type="submit" class="btn btn-sm btn-sr-primary px-3" title="Beli"><i class="bi bi-cart-plus-fill"></i></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="fs-1 text-muted mb-2">🔍</div>
                <h5 class="fw-bold">Tidak ada produk yang sesuai</h5>
                <a href="{{ route('katalog') }}" class="btn btn-sr-outline btn-sm rounded-pill mt-2">Semua Produk</a>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $produk->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
