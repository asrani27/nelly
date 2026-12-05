<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonfirmasiPembayaran extends Model
{
    use HasFactory;

    protected $table = 'konfirmasi_pembayaran';

    protected $primaryKey = 'id_konfirmasi';

    protected $fillable = [
        'id_pesanan',
        'id_bank',
        'nama_pengirim',
        'bank_asal',
        'jumlah_transfer',
        'bukti_transfer',
        'tgl_transfer',
        'status_verifikasi',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_transfer' => 'decimal:2',
            'tgl_transfer' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(BankToko::class, 'id_bank', 'id_bank');
    }

    public function getJumlahTransferRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) $this->jumlah_transfer, 0, ',', '.');
    }

    public function getBuktiTransferUrlAttribute(): string
    {
        if (! empty($this->bukti_transfer)) {
            if (str_starts_with($this->bukti_transfer, 'http')) {
                return $this->bukti_transfer;
            }

            return asset('storage/'.$this->bukti_transfer);
        }

        return '';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status_verifikasi) {
            'menunggu' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Menunggu Verifikasi</span>',
            'valid' => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Valid (Disetujui)</span>',
            'tidak_valid' => '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Tidak Valid (Ditolak)</span>',
            default => '<span class="badge bg-secondary">'.e($this->status_verifikasi).'</span>',
        };
    }
}
