<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(): View
    {
        $kategoriList = Kategori::query()->orderBy('nama_kategori')->get();

        $produkList = Produk::query()
            ->with('kategori')
            ->where('status', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        $pelangganList = User::query()
            ->whereHas('role', fn ($q) => $q->where('nama_role', 'pelanggan'))
            ->orderBy('nama_lengkap')
            ->get(['id_user', 'nama_lengkap', 'telepon']);

        $today = now()->toDateString();

        $transaksiHariIni = Pesanan::query()
            ->with(['user'])
            ->withCount(['detailPesanan as total_item' => fn ($q) => $q->select(DB::raw('COALESCE(SUM(jumlah), 0)'))])
            ->where('jenis_transaksi', 'offline')
            ->whereDate('tgl_pesanan', $today)
            ->latest('id_pesanan')
            ->take(10)
            ->get();

        $baseTodayQuery = Pesanan::query()
            ->where('jenis_transaksi', 'offline')
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->whereDate('tgl_pesanan', $today);

        $ringkasanHariIni = [
            'total_transaksi' => (clone $baseTodayQuery)->count(),
            'total_omset' => (float) (clone $baseTodayQuery)->sum('total_bayar'),
        ];

        return view('admin.kasir.index', compact(
            'kategoriList',
            'produkList',
            'pelangganList',
            'transaksiHariIni',
            'ringkasanHariIni',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $rolePelangganId = Role::query()->where('nama_role', 'pelanggan')->value('id_role');

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_produk' => ['required', 'integer', 'distinct', Rule::exists('produk', 'id_produk')],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'id_user' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id_user')->where('id_role', $rolePelangganId),
            ],
            'nama_pembeli' => ['nullable', 'string', 'max:150'],
            'telepon_penerima' => ['nullable', 'string', 'max:20'],
            'metode_pembayaran' => ['required', Rule::in(['tunai', 'qris', 'transfer'])],
            'uang_diterima' => ['nullable', 'numeric', 'min:0'],
            'catatan_pesanan' => ['nullable', 'string', 'max:500'],
        ]);

        $pesanan = DB::transaction(function () use ($validated): Pesanan {
            $sortedItems = collect($validated['items'])->sortBy('id_produk')->values();

            $totalHargaProduk = 0.0;
            $productsToUpdate = [];

            foreach ($sortedItems as $item) {
                $produk = Produk::query()
                    ->where('id_produk', $item['id_produk'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($produk->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'items' => 'Produk '.$produk->nama_produk.' sedang tidak aktif.',
                    ]);
                }

                $qty = (int) $item['jumlah'];
                if ($produk->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok '.$produk->nama_produk.' tidak mencukupi (tersedia: '.$produk->stok.' pcs).',
                    ]);
                }

                $hargaSatuan = (float) $produk->harga;
                $subtotal = $hargaSatuan * $qty;
                $totalHargaProduk += $subtotal;

                $productsToUpdate[] = [
                    'model' => $produk,
                    'qty' => $qty,
                    'harga' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];
            }

            $totalBayar = $totalHargaProduk;
            $metodePembayaran = $validated['metode_pembayaran'];

            if ($metodePembayaran === 'tunai') {
                $uangDiterima = (float) ($validated['uang_diterima'] ?? 0);
                if ($uangDiterima < $totalBayar) {
                    throw ValidationException::withMessages([
                        'uang_diterima' => 'Nominal uang diterima kurang dari total tagihan (Rp '.number_format($totalBayar, 0, ',', '.').').',
                    ]);
                }
                $kembalian = $uangDiterima - $totalBayar;
            } else {
                $uangDiterima = $totalBayar;
                $kembalian = 0.0;
            }

            $selectedUser = ! empty($validated['id_user'])
                ? User::query()->find($validated['id_user'])
                : null;

            $namaPembeli = trim((string) ($validated['nama_pembeli'] ?? ''));
            if ($namaPembeli === '') {
                $namaPembeli = $selectedUser?->nama_lengkap ?? 'Pelanggan Umum';
            }

            $telepon = trim((string) ($validated['telepon_penerima'] ?? ''));
            if ($telepon === '') {
                $telepon = $selectedUser?->telepon ?: '-';
            }

            $dateStr = now()->format('Ymd');
            $lastPosOrder = Pesanan::query()
                ->where('nomor_pesanan', 'like', "POS-{$dateStr}-%")
                ->lockForUpdate()
                ->latest('id_pesanan')
                ->first();

            $nextNumber = 1;
            if ($lastPosOrder) {
                $parts = explode('-', $lastPosOrder->nomor_pesanan);
                if (isset($parts[2]) && is_numeric($parts[2])) {
                    $nextNumber = ((int) $parts[2]) + 1;
                }
            }

            $nomorPesanan = sprintf('POS-%s-%04d', $dateStr, $nextNumber);

            $pesanan = Pesanan::create([
                'nomor_pesanan' => $nomorPesanan,
                'jenis_transaksi' => 'offline',
                'id_user' => $selectedUser?->id_user,
                'nama_pembeli' => $namaPembeli,
                'id_wilayah' => null,
                'tgl_pesanan' => now(),
                'total_harga_produk' => $totalHargaProduk,
                'ongkir' => 0,
                'total_bayar' => $totalBayar,
                'metode_pembayaran' => $metodePembayaran,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'alamat_tujuan' => 'Pembelian Langsung di Toko (On the Spot)',
                'telepon_penerima' => $telepon,
                'catatan_pesanan' => $validated['catatan_pesanan'] ?? null,
                'status_pesanan' => 'selesai',
            ]);

            foreach ($productsToUpdate as $row) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $row['model']->id_produk,
                    'harga_satuan' => $row['harga'],
                    'jumlah' => $row['qty'],
                    'subtotal' => $row['subtotal'],
                ]);

                $row['model']->decrement('stok', $row['qty']);
            }

            return $pesanan;
        });

        return redirect()->route('admin.kasir.struk', $pesanan->id_pesanan)
            ->with('success', 'Transaksi kasir '.$pesanan->nomor_pesanan.' berhasil diselesaikan.');
    }

    public function struk(Pesanan $pesanan): View
    {
        abort_unless($pesanan->isOffline(), 404);

        $pesanan->load(['user', 'detailPesanan.produk']);

        return view('admin.kasir.struk', compact('pesanan'));
    }
}
