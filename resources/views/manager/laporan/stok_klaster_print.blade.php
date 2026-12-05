@extends('layouts.print')

@section('title', 'Laporan Stok & Klaster Produk')

@section('print_content')
<div class="report-title">LAPORAN STOK &amp; HASIL KLASTER PRODUK (K-MEANS)</div>
<div class="report-period">
    Kondisi Inventori &amp; Data Mining Produk Per Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
</div>

<table class="table-print mb-4">
    <thead>
        <tr>
            <th style="width: 30px;">No</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga Satuan</th>
            <th style="width: 70px;">Sisa Stok</th>
            <th style="width: 80px;">Total Terjual</th>
            <th>Kategori Klaster</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rows as $idx => $r)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td>{{ $r['produk']->kode_produk }}</td>
                <td style="font-weight: bold;">{{ $r['produk']->nama_produk }}</td>
                <td>{{ $r['produk']->kategori?->nama_kategori ?? '-' }}</td>
                <td style="text-align: right;">{{ $r['produk']->harga_rupiah }}</td>
                <td style="text-align: center;">{{ $r['sisa_stok'] }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $r['total_terjual'] }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $r['cluster'] }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align: center; padding: 15px;">Tidak ada data produk.</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="background-color: #f9f9f9; font-weight: bold;">
            <td colspan="5" style="text-align: right;">TOTAL PRODUK:</td>
            <td style="text-align: center;">{{ array_sum(array_column($rows, 'sisa_stok')) }} pcs</td>
            <td style="text-align: center;">{{ array_sum(array_column($rows, 'total_terjual')) }} pcs</td>
            <td style="text-align: center;">{{ count($rows) }} Varian</td>
        </tr>
    </tfoot>
</table>
@endsection
