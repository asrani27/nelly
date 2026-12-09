<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\ClusteringDetail;
use App\Models\Kategori;
use App\Models\Pegawai;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Services\CsvExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(
        protected CsvExportService $csvService
    ) {}

    public function penjualan(Request $request): View|Response
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->query('status', 'selesai');
        $jenis = $request->filled('jenis') ? $request->string('jenis')->toString() : 'semua';

        $query = Pesanan::with(['user', 'wilayah'])
            ->withCount(['detailPesanan as total_item' => fn ($q) => $q->select(DB::raw('COALESCE(SUM(jumlah), 0)'))])
            ->whereBetween('tgl_pesanan', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()]);

        if ($status !== 'semua') {
            $query->where('status_pesanan', $status);
        }

        if (in_array($jenis, ['online', 'offline'], true)) {
            $query->where('jenis_transaksi', $jenis);
        }

        $pesanan = $query->latest('tgl_pesanan')->get();
        $summary = [
            'total_transaksi' => $pesanan->count(),
            'total_item' => $pesanan->sum('total_item'),
            'total_subtotal' => (float) $pesanan->sum('total_harga_produk'),
            'total_ongkir' => (float) $pesanan->sum('ongkir'),
            'total_omset' => (float) $pesanan->sum('total_bayar'),
            'rata_rata' => $pesanan->count() > 0 ? (float) $pesanan->sum('total_bayar') / $pesanan->count() : 0,
        ];

        if ($request->query('export') === 'csv') {
            $rows = [];
            $no = 1;
            foreach ($pesanan as $p) {
                $rows[] = [
                    $no++,
                    $p->nomor_pesanan,
                    $p->isOffline() ? 'Offline (Kasir)' : 'Online',
                    $p->tgl_pesanan->format('d/m/Y H:i'),
                    $p->nama_pembeli_label,
                    $p->total_item,
                    (float) $p->ongkir,
                    (float) $p->total_harga_produk,
                    (float) $p->total_bayar,
                    $p->status_label,
                ];
            }

            return $this->csvService->download(
                "Laporan_Penjualan_{$startDate}_{$endDate}.csv",
                ['No', 'Nomor Pesanan', 'Kanal', 'Tanggal Transaksi', 'Nama Pelanggan', 'Total Item', 'Ongkir', 'Subtotal', 'Total Bayar', 'Status'],
                $rows
            );
        }

        $view = $request->boolean('print') ? 'manager.laporan.penjualan_print' : 'manager.laporan.penjualan';

        return view($view, compact('pesanan', 'summary', 'startDate', 'endDate', 'status', 'jenis'));
    }

    public function pemesanan(Request $request): View|Response
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->query('status', 'semua');

        $query = Pesanan::with(['user', 'wilayah'])
            ->where('jenis_transaksi', 'online')
            ->whereBetween('tgl_pesanan', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()]);

        if ($status !== 'semua') {
            $query->where('status_pesanan', $status);
        }

        $pesanan = $query->latest('tgl_pesanan')->get();

        if ($request->query('export') === 'csv') {
            $rows = [];
            $no = 1;
            foreach ($pesanan as $p) {
                $rows[] = [$no++, $p->nomor_pesanan, $p->tgl_pesanan->format('d/m/Y H:i'), $p->telepon_penerima ? $p->user?->nama_lengkap : '-', $p->telepon_penerima, $p->wilayah?->kecamatan ?? '-', $p->nomor_resi ?? '-', $p->status_label];
            }

            return $this->csvService->download("Laporan_Pemesanan_{$startDate}_{$endDate}.csv", ['No', 'Nomor Pesanan', 'Tanggal Pesan', 'Nama Penerima', 'Telepon', 'Kecamatan', 'No Resi', 'Status'], $rows);
        }

        $view = $request->boolean('print') ? 'manager.laporan.pemesanan_print' : 'manager.laporan.pemesanan';

        return view($view, compact('pesanan', 'startDate', 'endDate', 'status'));
    }

    public function stokKlaster(Request $request): View|Response
    {
        $kategoriId = $request->query('id_kategori', 'semua');
        $clusterFilter = $request->query('cluster', 'semua');

        $query = Produk::with('kategori');
        if ($kategoriId !== 'semua') {
            $query->where('id_kategori', $kategoriId);
        }
        $produk = $query->orderBy('nama_produk')->get();

        $latestCluster = ClusteringDetail::join('clustering_analisis', 'clustering_detail.id_analisis', '=', 'clustering_analisis.id_analisis')
            ->select('clustering_detail.*')
            ->orderByDesc('clustering_analisis.id_analisis')
            ->get()->unique('id_produk')->keyBy('id_produk');

        $totalTerjual = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('pesanan.status_pesanan', 'selesai')
            ->select('detail_pesanan.id_produk', DB::raw('SUM(detail_pesanan.jumlah) as total_qty'))
            ->groupBy('detail_pesanan.id_produk')
            ->pluck('total_qty', 'id_produk');

        $rows = [];
        foreach ($produk as $p) {
            $c = $latestCluster->get($p->id_produk);
            $label = $c ? $c->cluster_kategori : 'Belum Teranalisis';
            if ($clusterFilter !== 'semua' && $label !== $clusterFilter) {
                continue;
            }
            $rows[] = ['produk' => $p, 'sisa_stok' => $p->stok, 'total_terjual' => (int) ($totalTerjual->get($p->id_produk) ?? 0), 'cluster' => $label];
        }

        $kategoriList = Kategori::all();

        if ($request->query('export') === 'csv') {
            $dataRows = [];
            $no = 1;
            foreach ($rows as $r) {
                $dataRows[] = [$no++, $r['produk']->kode_produk, $r['produk']->nama_produk, $r['produk']->kategori?->nama_kategori ?? '-', (float) $r['produk']->harga, $r['sisa_stok'], $r['total_terjual'], $r['cluster']];
            }

            return $this->csvService->download('Laporan_Stok_Klaster.csv', ['No', 'Kode', 'Nama Produk', 'Kategori', 'Harga', 'Sisa Stok', 'Total Terjual', 'Kategori Klaster'], $dataRows);
        }

        $view = $request->boolean('print') ? 'manager.laporan.stok_klaster_print' : 'manager.laporan.stok_klaster';

        return view($view, compact('rows', 'kategoriList', 'kategoriId', 'clusterFilter'));
    }

    public function pelanggan(Request $request): View|Response
    {
        $pelanggan = User::whereHas('role', fn ($q) => $q->where('nama_role', 'pelanggan'))
            ->withCount(['pesanan as total_transaksi' => fn ($q) => $q->where('status_pesanan', 'selesai')])
            ->withSum(['pesanan as total_belanja' => fn ($q) => $q->where('status_pesanan', 'selesai')], 'total_bayar')
            ->orderByDesc('total_belanja')
            ->get();

        if ($request->query('export') === 'csv') {
            $rows = [];
            $no = 1;
            foreach ($pelanggan as $p) {
                $rows[] = [$no++, $p->id_user, $p->nama_lengkap, $p->username, $p->email, $p->telepon, (int) $p->total_transaksi, (float) ($p->total_belanja ?? 0)];
            }

            return $this->csvService->download('Laporan_Pelanggan.csv', ['No', 'ID', 'Nama Lengkap', 'Username', 'Email', 'Telepon', 'Total Transaksi Selesai', 'Total Belanja (LTV)'], $rows);
        }

        $view = $request->boolean('print') ? 'manager.laporan.pelanggan_print' : 'manager.laporan.pelanggan';

        return view($view, compact('pelanggan'));
    }

    public function pegawai(Request $request): View|Response
    {
        $jabatan = $request->filled('jabatan') ? $request->string('jabatan')->toString() : 'semua';
        $status = $request->filled('status') ? $request->string('status')->toString() : 'semua';

        $query = Pegawai::query();

        if ($jabatan !== 'semua') {
            $query->where('jabatan', $jabatan);
        }

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $pegawai = $query->orderBy('kode_pegawai')->get();
        $jabatanList = Pegawai::query()->select('jabatan')->distinct()->orderBy('jabatan')->pluck('jabatan');

        $summary = [
            'total_pegawai' => $pegawai->count(),
            'pegawai_aktif' => $pegawai->where('status', 'aktif')->count(),
            'pegawai_nonaktif' => $pegawai->where('status', 'nonaktif')->count(),
            'total_jabatan' => $pegawai->pluck('jabatan')->unique()->count(),
        ];

        if ($request->query('export') === 'csv') {
            $rows = [];
            $no = 1;
            foreach ($pegawai as $p) {
                $rows[] = [
                    $no++,
                    $p->kode_pegawai,
                    $p->nama_pegawai,
                    $p->jabatan,
                    $p->telepon ?? '-',
                    $p->alamat ?? '-',
                    $p->tgl_masuk->format('d/m/Y'),
                    ucfirst($p->status),
                ];
            }

            return $this->csvService->download(
                'Laporan_Data_Pegawai.csv',
                ['No', 'Kode Pegawai', 'Nama Pegawai', 'Jabatan', 'No. Telepon', 'Alamat', 'Tanggal Masuk', 'Status'],
                $rows
            );
        }

        $view = $request->boolean('print') ? 'manager.laporan.pegawai_print' : 'manager.laporan.pegawai';

        return view($view, compact('pegawai', 'jabatanList', 'jabatan', 'status', 'summary'));
    }
}
