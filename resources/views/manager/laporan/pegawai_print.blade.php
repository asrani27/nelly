@extends('layouts.print')

@section('title', 'Laporan Data Pegawai')

@section('print_content')
<div class="report-title">LAPORAN DATA PEGAWAI TOKO</div>
<div class="report-period">
    Data Pegawai Per Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    (Jabatan: {{ $jabatan === 'semua' ? 'Semua Jabatan' : $jabatan }} | Status: {{ ucfirst($status) }})
</div>

<table class="table-print mb-4">
    <thead>
        <tr>
            <th style="width: 30px;">No</th>
            <th style="width: 85px;">Kode Pegawai</th>
            <th>Nama Lengkap</th>
            <th>Jabatan</th>
            <th style="width: 110px;">No. Telepon</th>
            <th>Alamat</th>
            <th style="width: 85px;">Tgl Masuk</th>
            <th style="width: 70px;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pegawai as $idx => $p)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td style="text-align: center;">{{ $p->kode_pegawai }}</td>
                <td style="font-weight: bold;">{{ $p->nama_pegawai }}</td>
                <td>{{ $p->jabatan }}</td>
                <td>{{ $p->telepon ?? '-' }}</td>
                <td>{{ $p->alamat ?? '-' }}</td>
                <td style="text-align: center;">{{ $p->tgl_masuk->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ ucfirst($p->status) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 15px;">Tidak ada data pegawai.</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="background-color: #f9f9f9; font-weight: bold;">
            <td colspan="5" style="text-align: right;">REKAPITULASI JUMLAH PEGAWAI:</td>
            <td colspan="3" style="text-align: center;">
                Total: {{ $summary['total_pegawai'] }} Orang (Aktif: {{ $summary['pegawai_aktif'] }} | Nonaktif: {{ $summary['pegawai_nonaktif'] }})
            </td>
        </tr>
    </tfoot>
</table>
@endsection
