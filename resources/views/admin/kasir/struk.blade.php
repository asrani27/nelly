<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $pesanan->nomor_pesanan }} - Toko Kue Sari Rasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Courier New', Courier, monospace;
            color: #000;
        }
        .receipt-card {
            max-width: 380px;
            margin: 0 auto;
            background: #fff;
            padding: 24px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            font-size: 13px;
        }
        .receipt-divider {
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        @media print {
            body {
                background-color: #fff;
            }
            .no-print {
                display: none !important;
            }
            .receipt-card {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                max-width: 100%;
                width: 80mm;
            }
            @page {
                margin: 4mm;
            }
        }
    </style>
</head>
<body class="py-4">
    <div class="container no-print mb-3" style="max-width: 560px; font-family: system-ui, -apple-system, sans-serif;">
        @include('layouts.partials.alerts')

        <div class="bg-white p-3 rounded-3 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('admin.kasir.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Transaksi Kasir Baru
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.pesanan.show', $pesanan->id_pesanan) }}" class="btn btn-outline-primary btn-sm">
                    Detail Pesanan
                </a>
                <button type="button" onclick="window.print()" class="btn btn-danger btn-sm fw-bold px-3">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>

    <div class="receipt-card">
        <div class="text-center mb-2">
            <div style="font-size: 28px; line-height: 1.1;">🍩</div>
            <div class="fw-bold" style="font-size: 15px;">TOKO KUE SARI RASA</div>
            <div style="font-size: 11px;">Donut &amp; Bakery Banjarbaru</div>
            <div style="font-size: 11px;">Jl. Ahmad Yani Km. 21, Landasan Ulin Utara</div>
            <div style="font-size: 11px;">Telp/WA: 0812-5555-8899</div>
        </div>

        <div class="receipt-divider"></div>

        <div style="font-size: 12px;">
            <div class="d-flex justify-content-between">
                <span>No. Struk</span>
                <span class="fw-bold">{{ $pesanan->nomor_pesanan }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Tanggal</span>
                <span>{{ $pesanan->tgl_pesanan->format('d/m/Y H:i') }} WITA</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Kasir</span>
                <span>{{ auth()->user()->nama_lengkap }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Pembeli</span>
                <span>{{ $pesanan->nama_pembeli_label }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Pembayaran</span>
                <span>{{ $pesanan->metode_pembayaran_label }}</span>
            </div>
        </div>

        <div class="receipt-divider"></div>

        <div>
            @foreach($pesanan->detailPesanan as $detail)
                <div class="mb-2">
                    <div class="fw-bold">{{ $detail->produk?->nama_produk ?? 'Produk' }}</div>
                    <div class="d-flex justify-content-between" style="font-size: 12px;">
                        <span>{{ $detail->jumlah }} x {{ $detail->harga_satuan_rupiah }}</span>
                        <span>{{ $detail->subtotal_rupiah }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="receipt-divider"></div>

        <div style="font-size: 13px;">
            <div class="d-flex justify-content-between fw-bold" style="font-size: 14px;">
                <span>TOTAL</span>
                <span>{{ $pesanan->total_bayar_rupiah }}</span>
            </div>
            <div class="d-flex justify-content-between mt-1">
                <span>BAYAR ({{ strtoupper($pesanan->metode_pembayaran) }})</span>
                <span>{{ $pesanan->uang_diterima_rupiah }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>KEMBALI</span>
                <span>{{ $pesanan->kembalian_rupiah }}</span>
            </div>
        </div>

        @if($pesanan->catatan_pesanan)
            <div class="receipt-divider"></div>
            <div style="font-size: 11px;">
                Catatan: {{ $pesanan->catatan_pesanan }}
            </div>
        @endif

        <div class="receipt-divider"></div>

        <div class="text-center mt-2" style="font-size: 11px;">
            <div>Terima kasih atas kunjungan Anda!</div>
            <div>Selamat menikmati kue &amp; donat segar Sari Rasa.</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
