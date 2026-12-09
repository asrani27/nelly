@extends('layouts.manager')

@section('title', 'Kelola Data Pegawai')
@section('page_title', 'Manajemen Data Pegawai Toko')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
        <div>
            <h6 class="fw-bold mb-0">Daftar Pegawai Toko Kue Sari Rasa</h6>
            <small class="text-muted">Kelola data pegawai produksi, kasir, pengemasan, dan kurir pengiriman</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('manager.laporan.pegawai') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                <i class="bi bi-printer me-1"></i> Laporan Pegawai
            </a>
            <button type="button" class="btn btn-warning btn-sm fw-semibold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahPegawai">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pegawai
            </button>
        </div>
    </div>

    <form action="{{ route('manager.pegawai.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Pencarian Pegawai</label>
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari kode, nama pegawai, jabatan, atau no. telepon..." value="{{ $search }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                <i class="bi bi-search me-1"></i> Cari
            </button>
            @if($search !== '' || $status !== 'semua')
                <a href="{{ route('manager.pegawai.index') }}" class="btn btn-outline-secondary btn-sm">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 45px;">No</th>
                    <th>Kode</th>
                    <th>Nama Pegawai</th>
                    <th>Jabatan</th>
                    <th>No. Telepon / WA</th>
                    <th>Alamat Domisili</th>
                    <th class="text-center">Tgl Masuk</th>
                    <th class="text-center">Status</th>
                    <th class="text-end pe-3" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pegawai as $idx => $p)
                    <tr>
                        <td class="ps-3">{{ ($pegawai->firstItem() ?? 1) + $idx }}</td>
                        <td><code>{{ $p->kode_pegawai }}</code></td>
                        <td class="fw-bold">{{ $p->nama_pegawai }}</td>
                        <td>{{ $p->jabatan }}</td>
                        <td>{{ $p->telepon ?? '-' }}</td>
                        <td style="max-width: 240px;">
                            <span class="text-truncate d-inline-block" style="max-width: 230px;" title="{{ $p->alamat }}">
                                {{ $p->alamat ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">{{ $p->tgl_masuk->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $p->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary btn-edit-pegawai"
                                title="Edit Pegawai"
                                data-action="{{ route('manager.pegawai.update', $p->id_pegawai) }}"
                                data-kode="{{ $p->kode_pegawai }}"
                                data-nama="{{ $p->nama_pegawai }}"
                                data-jabatan="{{ $p->jabatan }}"
                                data-telepon="{{ $p->telepon ?? '' }}"
                                data-alamat="{{ $p->alamat ?? '' }}"
                                data-tgl-masuk="{{ $p->tgl_masuk->format('Y-m-d') }}"
                                data-status="{{ $p->status }}"
                            >
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('manager.pegawai.destroy', $p->id_pegawai) }}" method="POST" class="d-inline" data-confirm="Hapus data pegawai {{ $p->nama_pegawai }}?" onsubmit="return confirm(this.dataset.confirm)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Pegawai">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada data pegawai yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($pegawai->hasPages())
    <div class="mt-3 d-flex justify-content-center">
        {{ $pegawai->links('pagination::bootstrap-5') }}
    </div>
@endif

<datalist id="jabatanOptions">
    @foreach($jabatanOptions as $optJabatan)
        <option value="{{ $optJabatan }}"></option>
    @endforeach
</datalist>

<!-- Modal Tambah Pegawai -->
<div class="modal fade" id="modalTambahPegawai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('manager.pegawai.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Data Pegawai Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Kode Pegawai</label>
                            <input type="text" name="kode_pegawai" class="form-control" value="{{ old('kode_pegawai', $suggestedKode) }}" placeholder="PGW-001" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Tanggal Masuk</label>
                            <input type="date" name="tgl_masuk" class="form-control" value="{{ old('tgl_masuk', now()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Lengkap Pegawai</label>
                            <input type="text" name="nama_pegawai" class="form-control" value="{{ old('nama_pegawai') }}" placeholder="Contoh: Rahmat Hidayat" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Jabatan / Divisi</label>
                            <input type="text" name="jabatan" list="jabatanOptions" class="form-control" value="{{ old('jabatan') }}" placeholder="Pilih atau ketik jabatan..." required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">No. Telepon / WhatsApp</label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" placeholder="0812-xxxx-xxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Domisili</label>
                            <textarea name="alamat" rows="2" class="form-control" placeholder="Alamat lengkap pegawai...">{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Simpan Pegawai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pegawai -->
<div class="modal fade" id="modalEditPegawai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditPegawai" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Data Pegawai</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Kode Pegawai</label>
                            <input type="text" name="kode_pegawai" id="editKodePegawai" class="form-control" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Tanggal Masuk</label>
                            <input type="date" name="tgl_masuk" id="editTglMasuk" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Lengkap Pegawai</label>
                            <input type="text" name="nama_pegawai" id="editNamaPegawai" class="form-control" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Jabatan / Divisi</label>
                            <input type="text" name="jabatan" id="editJabatan" list="jabatanOptions" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" id="editStatus" class="form-select" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">No. Telepon / WhatsApp</label>
                            <input type="text" name="telepon" id="editTelepon" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Domisili</label>
                            <textarea name="alamat" id="editAlamat" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit-pegawai').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditPegawai').action = btn.dataset.action;
            document.getElementById('editKodePegawai').value = btn.dataset.kode;
            document.getElementById('editNamaPegawai').value = btn.dataset.nama;
            document.getElementById('editJabatan').value = btn.dataset.jabatan;
            document.getElementById('editTelepon').value = btn.dataset.telepon;
            document.getElementById('editAlamat').value = btn.dataset.alamat;
            document.getElementById('editTglMasuk').value = btn.dataset.tglMasuk;
            document.getElementById('editStatus').value = btn.dataset.status;

            new bootstrap.Modal(document.getElementById('modalEditPegawai')).show();
        });
    });
</script>
@endpush
@endsection
