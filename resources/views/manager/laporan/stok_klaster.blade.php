@extends('layouts.manager')

@section('title', 'Laporan Stok & Klaster Produk')
@section('page_title', 'Laporan Stok & Klasifikasi Klaster Produk')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <form action="{{ route('manager.laporan.stok_klaster') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Kategori Produk</label>
            <select name="id_kategori" class="form-select">
                <option value="semua">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k->id_kategori }}" {{ $kategoriId == $k->id_kategori ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Klasifikasi Klaster</label>
            <select name="cluster" class="form-select">
                <option value="semua">Semua Klaster</option>
                <option value="Sangat Laku" {{ $clusterFilter === 'Sangat Laku' ? 'selected' : '' }}>Sangat Laku</option>
                <option value="Laku" {{ $clusterFilter === 'Laku' ? 'selected' : '' }}>Laku</option>
                <option value="Kurang Laku" {{ $clusterFilter === 'Kurang Laku' ? 'selected' : '' }}>Kurang Laku</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 py-2">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" class="btn btn-dark btn-sm py-2 px-3">
                <i class="bi bi-printer-fill me-1"></i> Cetak
            </a>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm py-2 px-3">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel
            </a>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 40px;">No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Sisa Stok</th>
                    <th class="text-center">Total Unit Terjual</th>
                    <th>Hasil Kategori Klaster</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $idx => $r)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td><code>{{ $r['produk']->kode_produk }}</code></td>
                        <td class="fw-bold">{{ $r['produk']->nama_produk }}</td>
                        <td>{{ $r['produk']->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="text-end">{{ $r['produk']->harga_rupiah }}</td>
                        <td class="text-center">
                            <span class="badge {{ $r['sisa_stok'] <= 10 ? 'bg-danger' : 'bg-success' }}">
                                {{ $r['sisa_stok'] }} pcs
                            </span>
                        </td>
                        <td class="text-center fw-bold">{{ $r['total_terjual'] }} pcs</td>
                        <td>
                            @if($r['cluster'] === 'Sangat Laku')
                                <span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Sangat Laku</span>
                            @elseif($r['cluster'] === 'Laku')
                                <span class="badge bg-primary"><i class="bi bi-graph-up me-1"></i>Laku</span>
                            @elseif($r['cluster'] === 'Kurang Laku')
                                <span class="badge bg-secondary"><i class="bi bi-arrow-down me-1"></i>Kurang Laku</span>
                            @else
                                <span class="badge bg-light text-dark border">{{ $r['cluster'] }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
