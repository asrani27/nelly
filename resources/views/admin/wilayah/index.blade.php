@extends('layouts.admin')

@section('title', 'Master Wilayah & Ongkir')
@section('page_title', 'Wilayah & Tarif Pengiriman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>Tarif ongkos kirim kurir toko di area Banjarbaru</div>
    <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Wilayah
    </button>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No</th>
                    <th>Kecamatan</th>
                    <th>Kota / Kab</th>
                    <th>Tarif Ongkir</th>
                    <th>Estimasi</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wilayah as $idx => $w)
                    <tr>
                        <td class="ps-3">{{ $idx + 1 }}</td>
                        <td class="fw-bold">{{ $w->kecamatan }}</td>
                        <td>{{ $w->kota_kabupaten }}</td>
                        <td class="fw-bold text-danger">{{ $w->tarif_rupiah }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $w->estimasi_hari ?? '-' }}</span></td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="openEditModal({{ $w->id_wilayah }}, '{{ addslashes($w->kecamatan) }}', '{{ addslashes($w->kota_kabupaten) }}', '{{ addslashes($w->provinsi) }}', {{ (int)$w->tarif_ongkir }}, '{{ addslashes($w->estimasi_hari ?? '') }}')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.wilayah.destroy', $w->id_wilayah) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus wilayah ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada wilayah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.wilayah.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Wilayah</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" placeholder="Landasan Ulin Utara" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Kota / Kab</label>
                        <input type="text" name="kota_kabupaten" class="form-control" value="Banjarbaru" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Provinsi</label>
                        <input type="text" name="provinsi" class="form-control" value="Kalimantan Selatan" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Tarif Ongkir (Rp)</label>
                        <input type="number" name="tarif_ongkir" class="form-control" placeholder="10000" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Estimasi</label>
                        <input type="text" name="estimasi_hari" class="form-control" placeholder="Hari yang sama (1-3 jam)">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit (Single Dynamic Modal) -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Wilayah</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Kecamatan</label>
                        <input type="text" name="kecamatan" id="editKecamatan" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Kota / Kab</label>
                        <input type="text" name="kota_kabupaten" id="editKota" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Provinsi</label>
                        <input type="text" name="provinsi" id="editProvinsi" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Tarif Ongkir (Rp)</label>
                        <input type="number" name="tarif_ongkir" id="editTarif" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Estimasi</label>
                        <input type="text" name="estimasi_hari" id="editEstimasi" class="form-control">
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
    function openEditModal(id, kec, kota, prov, tarif, est) {
        document.getElementById('formEdit').action = '/admin/wilayah/' + id;
        document.getElementById('editKecamatan').value = kec;
        document.getElementById('editKota').value = kota;
        document.getElementById('editProvinsi').value = prov;
        document.getElementById('editTarif').value = tarif;
        document.getElementById('editEstimasi').value = est;
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
</script>
@endpush

@endsection
