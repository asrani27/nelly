@extends('layouts.admin')

@section('title', 'Rekening Bank Toko')
@section('page_title', 'Rekening Tujuan Transfer Toko')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>Rekening bank untuk menerima pembayaran transfer pesanan pelanggan</div>
    <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Rekening
    </button>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No</th>
                    <th>Nama Bank</th>
                    <th>Nomor Rekening</th>
                    <th>Atas Nama</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banks as $idx => $b)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td class="fw-bold">{{ $b->nama_bank }}</td>
                        <td><code>{{ $b->no_rekening }}</code></td>
                        <td>{{ $b->atas_nama }}</td>
                        <td>
                            <span class="badge {{ $b->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="openEditBank({{ $b->id_bank }}, '{{ addslashes($b->nama_bank) }}', '{{ addslashes($b->no_rekening) }}', '{{ addslashes($b->atas_nama) }}', {{ $b->is_active ? 1 : 0 }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.bank.destroy', $b->id_bank) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus rekening ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada rekening bank.</td></tr>
                @endforelse
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.bank.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Rekening Bank</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Nama Bank</label>
                        <input type="text" name="nama_bank" class="form-control" placeholder="BCA / BRI / Mandiri" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Nomor Rekening</label>
                        <input type="text" name="no_rekening" class="form-control" placeholder="0838123456" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Atas Nama</label>
                        <input type="text" name="atas_nama" class="form-control" placeholder="Toko Kue Sari Rasa" required>
                    </div>
                    <div class="form-check mt-3">
                        <input type="checkbox" name="is_active" class="form-check-input" id="checkActive" checked>
                        <label class="form-check-label small" for="checkActive">Aktifkan rekening ini</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditBank" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Rekening Bank</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Nama Bank</label>
                        <input type="text" name="nama_bank" id="editNamaBank" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Nomor Rekening</label>
                        <input type="text" name="no_rekening" id="editNoRekening" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Atas Nama</label>
                        <input type="text" name="atas_nama" id="editAtasNama" class="form-control" required>
                    </div>
                    <div class="form-check mt-3">
                        <input type="checkbox" name="is_active" class="form-check-input" id="editIsActive">
                        <label class="form-check-label small" for="editIsActive">Aktifkan rekening ini</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openEditBank(id, nama, no, an, active) {
        document.getElementById('formEditBank').action = '/admin/bank/' + id;
        document.getElementById('editNamaBank').value = nama;
        document.getElementById('editNoRekening').value = no;
        document.getElementById('editAtasNama').value = an;
        document.getElementById('editIsActive').checked = active === 1;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>
@endpush

            </tbody>
        </table>
    </div>
</div>
@endsection
