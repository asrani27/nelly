@extends('layouts.print')

@section('title', 'Laporan Penjualan')

@section('print_content')
<div class="report-title">LAPORAN PENJUALAN &amp; PENDAPATAN TOKO</div>
<div class="report-period">
    Periode Transaksi: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
    (Kanal: {{ ucfirst($jenis) }} | Status: {{ ucfirst($status) }})
</div>

<table class="table-print mb-4">
    <thead>
        <tr>
            <th style="width: 30px;">No</th>
            <th>No. Pesanan</th>
            <th>Kanal</th>
            <th>Tanggal</th>
            <th>Nama Pelanggan</th>
            <th style="width: 50px;">Item</th>
            <th>Ongkir</th>
            <th>Subtotal Produk</th>
            <th>Total Bayar</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pesanan as $idx => $p)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td>{{ $p->nomor_pesanan }}</td>
                <td style="text-align: center;">{{ $p->isOffline() ? 'Offline' : 'Online' }}</td>
                <td>{{ $p->tgl_pesanan->format('d/m/Y H:i') }}</td>
                <td>{{ $p->nama_pembeli_label }}</td>
                <td style="text-align: center;">{{ $p->total_item }}</td>
                <td style="text-align: right;">{{ $p->ongkir_rupiah }}</td>
                <td style="text-align: right;">{{ $p->total_harga_produk_rupiah }}</td>
                <td style="text-align: right; font-weight: bold;">{{ $p->total_bayar_rupiah }}</td>
                <td style="text-align: center;">{{ $p->status_label }}</td>
            </tr>
        @empty
            <tr><td colspan="10" style="text-align: center; padding: 15px;">Tidak ada transaksi pada periode yang dipilih.</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr style="background-color: #f9f9f9; font-weight: bold;">
            <td colspan="5" style="text-align: right;">TOTAL KESELURUHAN:</td>
            <td style="text-align: center;">{{ $summary['total_item'] }}</td>
            <td style="text-align: right;">Rp {{ number_format($summary['total_ongkir'], 0, ',', '.') }}</td>
            <td style="text-align: right;">Rp {{ number_format($summary['total_subtotal'], 0, ',', '.') }}</td>
            <td style="text-align: right;">Rp {{ number_format($summary['total_omset'], 0, ',', '.') }}</td>
            <td></td>
        </tr>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <td colspan="8" style="text-align: right;">RATA-RATA NILAI TRANSAKSI (AOV):</td>
            <td style="text-align: right;" colspan="2">Rp {{ number_format($summary['rata_rata'], 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
@endsection
