@extends('layouts.manager')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan & Pendapatan')

@section('content')
<!-- Filter & Action Card -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <form action="{{ route('manager.laporan.penjualan') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Kanal Transaksi</label>
            <select name="jenis" class="form-select">
                <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Kanal</option>
                <option value="online" {{ $jenis === 'online' ? 'selected' : '' }}>Online</option>
                <option value="offline" {{ $jenis === 'offline' ? 'selected' : '' }}>Offline (Kasir)</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Status Pesanan</label>
            <select name="status" class="form-select">
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai Saja</option>
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="dikirim" {{ $status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 py-2">
                <i class="bi bi-funnel me-1"></i> Terapkan Filter
            </button>
            <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" class="btn btn-dark btn-sm py-2 px-3" title="Cetak Laporan">
                <i class="bi bi-printer-fill me-1"></i> Cetak
            </a>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm py-2 px-3" title="Export CSV / Excel">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel
            </a>
        </div>
    </form>
</div>

<!-- Summary Widgets -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-success">
            <div class="text-muted small">Total Omset Penjualan</div>
            <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($summary['total_omset'], 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-primary">
            <div class="text-muted small">Total Ongkos Kirim</div>
            <h4 class="fw-bold mb-0 text-primary">Rp {{ number_format($summary['total_ongkir'], 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-warning">
            <div class="text-muted small">Rata-rata Transaksi</div>
            <h4 class="fw-bold mb-0 text-dark">Rp {{ number_format($summary['rata_rata'], 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-info">
            <div class="text-muted small">Total Transaksi / Item</div>
            <h4 class="fw-bold mb-0 text-info">{{ $summary['total_transaksi'] }} trx / {{ $summary['total_item'] }} pcs</h4>
        </div>
    </div>
</div>

<!-- Table Data -->
<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 40px;">No</th>
                    <th>Nomor Pesanan</th>
                    <th>Kanal</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Item</th>
                    <th class="text-end">Ongkir</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $idx => $p)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td><code>{{ $p->nomor_pesanan }}</code></td>
                        <td>
                            <span class="badge {{ $p->isOffline() ? 'bg-dark' : 'bg-light text-dark border' }}">
                                {{ $p->isOffline() ? 'Offline' : 'Online' }}
                            </span>
                        </td>
                        <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">{{ $p->nama_pembeli_label }}</td>
                        <td class="text-center">{{ $p->total_item }} pcs</td>
                        <td class="text-end">{{ $p->ongkir_rupiah }}</td>
                        <td class="text-end">{{ $p->total_harga_produk_rupiah }}</td>
                        <td class="text-end fw-bold text-danger">{{ $p->total_bayar_rupiah }}</td>
                        <td>{!! $p->status_badge !!}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada transaksi dalam periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
