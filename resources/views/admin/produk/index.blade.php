@extends('layouts.admin')

@section('title', 'Master Produk')
@section('page_title', 'Manajemen Master Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>Katalog master produk bakery &amp; donat Sari Rasa</div>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-danger btn-sm rounded-pill px-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
    </a>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
    <form action="{{ route('admin.produk.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama atau kode produk..." value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $cat)
                    <option value="{{ $cat->id_kategori }}" {{ request('kategori') == $cat->id_kategori ? 'selected' : '' }}>
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100">Cari</button>
            @if(request()->hasAny(['q', 'kategori', 'status']))
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            @endif
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Produk</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $p)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}" class="rounded me-2 border" style="width: 44px; height: 44px; object-fit: cover;">
                                <div class="fw-bold">{{ $p->nama_produk }}</div>
                            </div>
                        </td>
                        <td><code>{{ $p->kode_produk }}</code></td>
                        <td>{{ $p->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="fw-bold text-danger">{{ $p->harga_rupiah }}</td>
                        <td>
                            <span class="badge {{ $p->stok <= 10 ? 'bg-danger' : 'bg-success' }}">
                                {{ $p->stok }} pcs
                            </span>
                        </td>
                        <td>{{ $p->berat_gram }} g</td>
                        <td>
                            <span class="badge {{ $p->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.produk.edit', $p->id_produk) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus/nonaktifkan produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada produk ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $produk->links('pagination::bootstrap-5') }}
</div>
@endsection
