<!-- Bank Transfer Targets -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-bank text-primary me-2"></i>Rekening Resmi Toko</h6>
    <div class="list-group list-group-flush mb-2">
        @foreach($banks as $b)
            <div class="list-group-item px-0 py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold text-dark small">{{ $b->nama_bank }}</div>
                        <code class="fs-6 fw-bold text-primary">{{ $b->no_rekening }}</code>
                        <small class="text-muted d-block" style="font-size: 11px;">a.n {{ $b->atas_nama }}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $b->no_rekening }}'); alert('Nomor rekening disalin!')">
                        Salin
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Upload Transfer Proof Form -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <h6 class="fw-bold mb-3"><i class="bi bi-cloud-arrow-up text-success me-2"></i>Bukti Pembayaran</h6>

    @if($pesanan->konfirmasiPembayaran)
        <div class="p-3 bg-light rounded-3 mb-3 border">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold">Status Verifikasi:</span>
                {!! $pesanan->konfirmasiPembayaran->status_badge !!}
            </div>
            <div class="small text-muted mb-1">Pengirim: {{ $pesanan->konfirmasiPembayaran->nama_pengirim }} ({{ $pesanan->konfirmasiPembayaran->bank_asal }})</div>
            <div class="small text-muted mb-2">Jumlah: {{ $pesanan->konfirmasiPembayaran->jumlah_transfer_rupiah }}</div>
            
            @if($pesanan->konfirmasiPembayaran->bukti_transfer_url)
                <div class="text-center my-2">
                    <a href="{{ $pesanan->konfirmasiPembayaran->bukti_transfer_url }}" target="_blank">
                        <img src="{{ $pesanan->konfirmasiPembayaran->bukti_transfer_url }}" alt="Bukti Transfer" class="img-thumbnail rounded" style="max-height: 160px;">
                    </a>
                    <small class="text-muted d-block mt-1">Klik gambar untuk melihat</small>
                </div>
            @endif

            @if($pesanan->konfirmasiPembayaran->catatan_admin)
                <div class="alert alert-info py-2 small mb-0 mt-2">
                    <strong>Catatan Admin:</strong> {{ $pesanan->konfirmasiPembayaran->catatan_admin }}
                </div>
            @endif
        </div>
    @endif

    @if(in_array($pesanan->status_pesanan, ['pending', 'menunggu_verifikasi']))
        <form action="{{ route('pesanan.konfirmasi', $pesanan->nomor_pesanan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
                <label class="form-label small fw-semibold">Bank Tujuan Transfer</label>
                <select name="id_bank" class="form-select form-select-sm" required>
                    @foreach($banks as $b)
                        <option value="{{ $b->id_bank }}">{{ $b->nama_bank }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold">Nama Pemilik Rekening</label>
                <input type="text" name="nama_pengirim" class="form-control form-control-sm" value="{{ old('nama_pengirim', auth()->user()->nama_lengkap) }}" required>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Bank Asal</label>
                    <input type="text" name="bank_asal" class="form-control form-control-sm" placeholder="BCA / Mandiri / BRI" value="{{ old('bank_asal') }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Nominal Transfer</label>
                    <input type="number" name="jumlah_transfer" class="form-control form-control-sm" value="{{ (int)$pesanan->total_bayar }}" required>
                </div>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold">Waktu Transfer</label>
                <input type="datetime-local" name="tgl_transfer" class="form-control form-control-sm" value="{{ date('Y-m-d\TH:i') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Foto Bukti Transfer (Max 2MB)</label>
                <input type="file" name="bukti_transfer" class="form-control form-control-sm" accept="image/jpeg,image/png,image/jpg" required>
            </div>

            <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
                <i class="bi bi-upload me-1"></i> {{ $pesanan->konfirmasiPembayaran ? 'Unggah Ulang Bukti' : 'Kirim Bukti Pembayaran' }}
            </button>
        </form>
    @endif
</div>
