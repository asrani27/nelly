@extends('layouts.print')

@section('title', 'Laporan Pelanggan')

@section('print_content')
<div class="report-title">LAPORAN DATA &amp; LOYALITAS PELANGGAN (LIFETIME VALUE)</div>
<div class="report-period">
    Data Akumulasi Transaksi Per Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
</div>

<table class="table-print mb-4">
    <thead>
        <tr>
            <th style="width: 30px;">No</th>
            <th>ID Pelanggan</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>No. Telepon / WA</th>
            <th style="width: 90px;">Total Transaksi</th>
            <th>Total Belanja (LTV)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pelanggan as $idx => $p)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td style="text-align: center;">#{{ $p->id_user }}</td>
                <td style="font-weight: bold;">{{ $p->nama_lengkap }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->telepon ?? '-' }}</td>
                <td style="text-align: center;">{{ $p->total_transaksi }} Transaksi</td>
                <td style="text-align: right; font-weight: bold;">Rp {{ number_format((float)$p->total_belanja, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" style="text-align: center; padding: 15px;">Belum ada data pelanggan.</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="background-color: #f9f9f9; font-weight: bold;">
            <td colspan="5" style="text-align: right;">TOTAL AKUMULASI PENDAPATAN PELANGGAN:</td>
            <td style="text-align: center;">{{ $pelanggan->sum('total_transaksi') }} Trx</td>
            <td style="text-align: right;">Rp {{ number_format((float)$pelanggan->sum('total_belanja'), 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
@endsection
