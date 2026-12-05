@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Data Produk: ' . $produk->nama_produk)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kode Produk (Unik)</label>
                        <input type="text" name="kode_produk" class="form-control" value="{{ old('kode_produk', $produk->kode_produk) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            @foreach($kategori as $c)
                                <option value="{{ $c->id_kategori }}" {{ old('id_kategori', $produk->id_kategori) == $c->id_kategori ? 'selected' : '' }}>
                                    {{ $c->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="{{ old('harga', (int)$produk->harga) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sisa Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Berat (Gram)</label>
                        <input type="number" step="0.01" name="berat_gram" class="form-control" value="{{ old('berat_gram', $produk->berat_gram) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Produk</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" {{ old('status', $produk->status) == 'aktif' ? 'selected' : '' }}>Aktif (Tampil di Katalog)</option>
                            <option value="nonaktif" {{ old('status', $produk->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ganti Foto Produk (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png,image/jpg">
                        <div class="mt-2 d-flex align-items-center">
                            <span class="small text-muted me-2">Foto Saat Ini:</span>
                            <img src="{{ $produk->gambar_url }}" alt="" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
