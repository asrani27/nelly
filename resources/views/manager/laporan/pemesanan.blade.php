@extends('layouts.manager')

@section('title', 'Laporan Pemesanan')
@section('page_title', 'Laporan Pemesanan & Pengiriman')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <form action="{{ route('manager.laporan.pemesanan') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Status Pesanan</label>
            <select name="status" class="form-select">
                <option value="semua">Semua Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="menunggu_verifikasi" {{ $status === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="dikirim" {{ $status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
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
                    <th>Nomor Pesanan</th>
                    <th>Tanggal Pesan</th>
                    <th>Nama Penerima</th>
                    <th>Telepon</th>
                    <th>Kecamatan / Kota</th>
                    <th>No. Resi Kurir</th>
                    <th>Status Pesanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $idx => $p)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td><code>{{ $p->nomor_pesanan }}</code></td>
                        <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">{{ $p->telepon_penerima ? $p->user?->nama_lengkap : '-' }}</td>
                        <td>{{ $p->telepon_penerima }}</td>
                        <td>{{ $p->wilayah?->kecamatan ?? '-' }}, {{ $p->wilayah?->kota_kabupaten ?? '-' }}</td>
                        <td><code>{{ $p->nomor_resi ?? '-' }}</code></td>
                        <td>{!! $p->status_badge !!}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data pemesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
