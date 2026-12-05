@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('page_title', 'Verifikasi Bukti Transfer Pembayaran')

@section('content')
<div class="d-flex flex-wrap gap-1 mb-3">
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill">
        Semua ({{ $counts['semua'] }})
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="btn btn-sm {{ request('status') === 'menunggu' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} rounded-pill">
        Menunggu Verifikasi ({{ $counts['menunggu'] }})
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'valid']) }}" class="btn btn-sm {{ request('status') === 'valid' ? 'btn-success' : 'btn-outline-success' }} rounded-pill">
        Valid / Disetujui ({{ $counts['valid'] }})
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'tidak_valid']) }}" class="btn btn-sm {{ request('status') === 'tidak_valid' ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill">
        Tidak Valid / Ditolak ({{ $counts['tidak_valid'] }})
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Pesanan</th>
                    <th>Pengirim &amp; Asal Bank</th>
                    <th>Bank Toko</th>
                    <th>Nominal</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($konfirmasi as $k)
                    <tr>
                        <td class="ps-3">
                            <a href="{{ route('admin.pesanan.show', $k->pesanan?->id_pesanan) }}" class="fw-bold text-decoration-none">
                                {{ $k->pesanan?->nomor_pesanan }}
                            </a>
                            <div class="text-muted" style="font-size: 11px;">{{ $k->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $k->nama_pengirim }}</div>
                            <div class="text-muted">{{ $k->bank_asal }}</div>
                        </td>
                        <td>{{ $k->bank?->nama_bank }}</td>
                        <td class="fw-bold text-danger">{{ $k->jumlah_transfer_rupiah }}</td>
                        <td>
                            @if($k->bukti_transfer_url)
                                <a href="{{ $k->bukti_transfer_url }}" target="_blank">
                                    <img src="{{ $k->bukti_transfer_url }}" alt="Bukti" class="img-thumbnail rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{!! $k->status_badge !!}</td>
                        <td class="text-end pe-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="openVerifModal({{ $k->id_konfirmasi }}, '{{ $k->pesanan?->nomor_pesanan }}', '{{ addslashes($k->nama_pengirim) }}', '{{ $k->jumlah_transfer_rupiah }}', '{{ $k->bukti_transfer_url }}', '{{ $k->status_verifikasi }}', '{{ addslashes($k->catatan_admin ?? '') }}')">
                                <i class="bi bi-shield-check me-1"></i> Periksa
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada konfirmasi pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
<!-- Modal Verifikasi -->
<div class="modal fade" id="modalVerif" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formVerif" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="modalVerifTitle">Verifikasi Pembayaran</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 text-center">
                            <div class="border rounded p-2 bg-light mb-2">
                                <img id="previewBukti" src="" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 280px;">
                            </div>
                            <small class="text-muted">Bukti transfer yang diunggah pembeli</small>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label class="form-label small text-muted mb-0">Nama Pengirim</label>
                                <div class="fw-bold fs-6" id="textPengirim"></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted mb-0">Nominal Transfer</label>
                                <div class="fw-bold fs-5 text-danger" id="textNominal"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Keputusan Verifikasi</label>
                                <select name="status_verifikasi" id="selectStatusVerif" class="form-select form-select-sm" required>
                                    <option value="valid">Setujui (Valid / Dana Diterima)</option>
                                    <option value="tidak_valid">Tolak (Tidak Valid / Dana Belum Masuk)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Catatan Admin Kasir</label>
                                <textarea name="catatan_admin" id="textareaCatatan" rows="3" class="form-control form-control-sm" placeholder="Contoh: Dana telah dicek di mutasi rekening BCA. Pembayaran sah."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openVerifModal(id, noPesanan, nama, nominal, buktiUrl, status, catatan) {
        document.getElementById('formVerif').action = '/admin/verifikasi-pembayaran/' + id;
        document.getElementById('modalVerifTitle').innerText = 'Verifikasi Pesanan ' + noPesanan;
        document.getElementById('textPengirim').innerText = nama;
        document.getElementById('textNominal').innerText = nominal;
        document.getElementById('previewBukti').src = buktiUrl || '';
        document.getElementById('selectStatusVerif').value = (status === 'tidak_valid' ? 'tidak_valid' : 'valid');
        document.getElementById('textareaCatatan').value = catatan || '';
        new bootstrap.Modal(document.getElementById('modalVerif')).show();
    }
</script>
@endpush

    {{ $konfirmasi->links('pagination::bootstrap-5') }}
</div>
@endsection
