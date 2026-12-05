@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Manajemen Data Pelanggan Terdaftar')

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
    <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="row g-2">
        <div class="col-md-10">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama, email, username, atau no telepon pelanggan..." value="{{ request('q') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-primary w-100">Cari Pelanggan</button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Kontak / WhatsApp</th>
                    <th>Alamat Pengiriman</th>
                    <th>Total Transaksi Selesai</th>
                    <th>Total Belanja (LTV)</th>
                    <th>Terdaftar Sejak</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $p)
                    <tr>
                        <td class="ps-3">#{{ $p->id_user }}</td>
                        <td>
                            <div class="fw-bold">{{ $p->nama_lengkap }}</div>
                            <small class="text-muted">{{ $p->email }} &bull; <code>{{ $p->username }}</code></small>
                        </td>
                        <td>{{ $p->telepon ?? '-' }}</td>
                        <td style="max-width: 250px;">
                            <span class="text-truncate d-inline-block" style="max-width: 240px;" title="{{ $p->alamat }}">
                                {{ $p->alamat ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $p->total_pesanan_selesai }} Selesai</span>
                            <small class="text-muted d-block">Dari {{ $p->total_pesanan }} total order</small>
                        </td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format((float)$p->total_belanja, 0, ',', '.') }}
                        </td>
                        <td>{{ $p->created_at ? $p->created_at->format('d/m/Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pelanggan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $pelanggan->links('pagination::bootstrap-5') }}
</div>
@endsection
