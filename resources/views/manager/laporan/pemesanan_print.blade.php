@extends('layouts.print')

@section('title', 'Laporan Pemesanan')

@section('print_content')
<div class="report-title">LAPORAN STATUS PEMESANAN &amp; PENGIRIMAN</div>
<div class="report-period">
    Periode Transaksi: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
    (Status: {{ ucfirst($status) }})
</div>

<table class="table-print mb-4">
    <thead>
        <tr>
            <th style="width: 30px;">No</th>
            <th>No. Pesanan</th>
            <th>Tanggal Pesan</th>
            <th>Nama Penerima</th>
            <th>No. Telepon</th>
            <th>Kecamatan Wilayah</th>
            <th>No. Resi Kurir</th>
            <th>Status Pesanan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pesanan as $idx => $p)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td>{{ $p->nomor_pesanan }}</td>
                <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                <td>{{ $p->telepon_penerima ? $p->user?->nama_lengkap : '-' }}</td>
                <td>{{ $p->telepon_penerima }}</td>
                <td>{{ $p->wilayah?->kecamatan ?? '-' }}, {{ $p->wilayah?->kota_kabupaten ?? '-' }}</td>
                <td>{{ $p->nomor_resi ?? '-' }}</td>
                <td style="text-align: center;">{{ $p->status_label }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align: center; padding: 15px;">Tidak ada pemesanan dalam periode ini.</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="background-color: #f9f9f9; font-weight: bold;">
            <td colspan="7" style="text-align: right;">TOTAL PESANAN TERCATAT:</td>
            <td style="text-align: center;">{{ $pesanan->count() }} Pesanan</td>
        </tr>
    </tfoot>
</table>
@endsection
