<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Laporan') - Toko Kue Sari Rasa Banjarbaru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #fff;
            font-size: 11pt;
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .kop-logo {
            font-size: 42pt;
            line-height: 1;
        }
        .kop-title {
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
            text-transform: uppercase;
        }
        .kop-sub {
            font-size: 10pt;
            margin-bottom: 2px;
        }
        .report-title {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            font-size: 13pt;
            margin-bottom: 4px;
        }
        .report-period {
            text-align: center;
            font-size: 10.5pt;
            margin-bottom: 20px;
        }
        .table-print {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }
        .table-print th, .table-print td {
            border: 1px solid #333;
            padding: 6px 8px;
        }
        .table-print th {
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            text-align: center;
            font-weight: bold;
        }
        .ttd-box {
            margin-top: 40px;
            float: right;
            text-align: center;
            width: 280px;
        }
        .ttd-space {
            height: 70px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                size: A4;
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body class="p-4">
    <!-- Non-printable top action bar -->
    <div class="no-print bg-light p-3 mb-4 rounded border d-flex justify-content-between align-items-center">
        <div>
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm me-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Sistem
            </a>
            <span class="small text-muted">Pratinjau Cetak Laporan Resmi</span>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-primary btn-sm px-4 fw-bold">
                <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen (Print / PDF)
            </button>
        </div>
    </div>

    <!-- Official Kop Surat -->
    <div class="kop-surat">
        <div class="row align-items-center">
            <div class="col-2 text-center">
                <div class="kop-logo">🍩</div>
            </div>
            <div class="col-10 text-center">
                <div class="kop-title">TOKO KUE SARI RASA DONUT &amp; BAKERY</div>
                <div class="kop-sub">Spesialis Donat Lembut, Aneka Roti, Bolu Tradisional &amp; Kue Tart Ulang Tahun</div>
                <div class="kop-sub">Jl. Ahmad Yani Km. 21, Kel. Landasan Ulin Utara, Kec. Liang Anggang, Kota Banjarbaru, Kalsel 70724</div>
                <div class="kop-sub" style="font-size: 9pt;">Telp/WA: 0812-5555-8899 | Email: info@sarirasabakery.com</div>
            </div>
        </div>
    </div>

    <!-- Content of the Report -->
    @yield('print_content')

    <!-- Official Signature Section -->
    <div class="row mt-4">
        <div class="col-6">
            <small class="text-muted d-block mt-4" style="font-size: 8pt;">
                Dicetak otomatis dari Sistem Informasi Toko Kue Sari Rasa<br>
                Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WITA
            </small>
        </div>
        <div class="col-6">
            <div class="ttd-box">
                <div>Banjarbaru, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div class="fw-bold">Pimpinan / Pemilik Toko,</div>
                <div class="ttd-space"></div>
                <div class="fw-bold" style="text-decoration: underline;">( H. Agus Santoso, S.E. )</div>
                <div class="small">Owner Toko Kue Sari Rasa</div>
            </div>
        </div>
    </div>
</body>
</html>
