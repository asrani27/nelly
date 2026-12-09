@extends('layouts.manager')

@section('title', 'Laporan Data Pegawai')
@section('page_title', 'Laporan Data Pegawai Toko')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
        <div>
            <h6 class="fw-bold mb-0">Filter &amp; Cetak Laporan Data Pegawai</h6>
            <small class="text-muted">Cetak rekapitulasi resmi ber-kop surat atau unduh ke format CSV/Excel</small>
        </div>
        <a href="{{ route('manager.pegawai.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-people-fill me-1"></i> Kelola Data Pegawai
        </a>
    </div>
    <form action="{{ route('manager.laporan.pegawai') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Jabatan / Divisi</label>
            <select name="jabatan" class="form-select">
                <option value="semua">Semua Jabatan</option>
                @foreach($jabatanList as $itemJabatan)
                    <option value="{{ $itemJabatan }}" {{ $jabatan === $itemJabatan ? 'selected' : '' }}>
                        {{ $itemJabatan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Status Pegawai</label>
            <select name="status" class="form-select">
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 py-2">
                <i class="bi bi-funnel me-1"></i> Filter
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

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-primary">
            <div class="text-muted small">Total Pegawai</div>
            <h4 class="fw-bold mb-0 text-primary">{{ $summary['total_pegawai'] }} Orang</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-success">
            <div class="text-muted small">Pegawai Aktif</div>
            <h4 class="fw-bold mb-0 text-success">{{ $summary['pegawai_aktif'] }} Orang</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-secondary">
            <div class="text-muted small">Pegawai Nonaktif</div>
            <h4 class="fw-bold mb-0 text-secondary">{{ $summary['pegawai_nonaktif'] }} Orang</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-info">
            <div class="text-muted small">Jumlah Jabatan</div>
            <h4 class="fw-bold mb-0 text-info">{{ $summary['total_jabatan'] }} Posisi</h4>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 40px;">No</th>
                    <th>Kode Pegawai</th>
                    <th>Nama Pegawai</th>
                    <th>Jabatan</th>
                    <th>No. Telepon / WA</th>
                    <th>Alamat Domisili</th>
                    <th class="text-center">Tgl Masuk</th>
                    <th class="text-center pe-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pegawai as $idx => $p)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td><code>{{ $p->kode_pegawai }}</code></td>
                        <td class="fw-bold">{{ $p->nama_pegawai }}</td>
                        <td>{{ $p->jabatan }}</td>
                        <td>{{ $p->telepon ?? '-' }}</td>
                        <td style="max-width: 260px;">{{ $p->alamat ?? '-' }}</td>
                        <td class="text-center">{{ $p->tgl_masuk->format('d/m/Y') }}</td>
                        <td class="text-center pe-3">
                            <span class="badge {{ $p->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada data pegawai yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
