<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'jenis_transaksi' => 'online',
        'metode_pembayaran' => 'transfer',
    ];

    protected $fillable = [
        'nomor_pesanan',
        'jenis_transaksi',
        'id_user',
        'nama_pembeli',
        'id_wilayah',
        'tgl_pesanan',
        'total_harga_produk',
        'ongkir',
        'total_bayar',
        'metode_pembayaran',
        'uang_diterima',
        'kembalian',
        'alamat_tujuan',
        'telepon_penerima',
        'catatan_pesanan',
        'nomor_resi',
        'catatan_kurir',
        'status_pesanan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pesanan' => 'datetime',
            'total_harga_produk' => 'decimal:2',
            'ongkir' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'uang_diterima' => 'decimal:2',
            'kembalian' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(WilayahPengiriman::class, 'id_wilayah', 'id_wilayah');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function konfirmasiPembayaran(): HasOne
    {
        return $this->hasOne(KonfirmasiPembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function isOffline(): bool
    {
        return $this->jenis_transaksi === 'offline';
    }

    public function getNamaPembeliLabelAttribute(): string
    {
        if (! empty($this->nama_pembeli)) {
            return $this->nama_pembeli;
        }

        if ($this->user?->nama_lengkap) {
            return $this->user->nama_lengkap;
        }

        return $this->isOffline() ? 'Pelanggan Umum' : '-';
    }

    public function getMetodePembayaranLabelAttribute(): string
    {
        return match ($this->metode_pembayaran) {
            'tunai' => 'Tunai (Cash)',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            default => strtoupper((string) $this->metode_pembayaran),
        };
    }

    public function getTotalHargaProdukRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_harga_produk, 0, ',', '.');
    }

    public function getOngkirRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) $this->ongkir, 0, ',', '.');
    }

    public function getTotalBayarRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_bayar, 0, ',', '.');
    }

    public function getUangDiterimaRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) ($this->uang_diterima ?? $this->total_bayar), 0, ',', '.');
    }

    public function getKembalianRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) ($this->kembalian ?? 0), 0, ',', '.');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status_pesanan) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Menunggu Pembayaran</span>',
            'menunggu_verifikasi' => '<span class="badge bg-info text-dark"><i class="bi bi-search me-1"></i>Menunggu Verifikasi</span>',
            'diproses' => '<span class="badge bg-primary"><i class="bi bi-gear-wide-connected me-1"></i>Diproses / Dikemas</span>',
            'dikirim' => '<span class="badge bg-info"><i class="bi bi-truck me-1"></i>Sedang Dikirim</span>',
            'selesai' => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Selesai</span>',
            'dibatalkan' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Dibatalkan</span>',
            default => '<span class="badge bg-secondary">'.e($this->status_pesanan).'</span>',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_pesanan) {
            'pending' => 'Pending (Belum Bayar)',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diproses' => 'Diproses / Dikemas',
            'dikirim' => 'Sedang Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst((string) $this->status_pesanan),
        };
    }
}
