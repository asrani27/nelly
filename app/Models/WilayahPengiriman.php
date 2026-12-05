<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WilayahPengiriman extends Model
{
    use HasFactory;

    protected $table = 'wilayah_pengiriman';

    protected $primaryKey = 'id_wilayah';

    public $timestamps = false;

    protected $fillable = [
        'provinsi',
        'kota_kabupaten',
        'kecamatan',
        'tarif_ongkir',
        'estimasi_hari',
    ];

    protected function casts(): array
    {
        return [
            'tarif_ongkir' => 'decimal:2',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_wilayah', 'id_wilayah');
    }

    public function getTarifRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) $this->tarif_ongkir, 0, ',', '.');
    }

    public function getNamaLengkapWilayahAttribute(): string
    {
        return "{$this->kecamatan}, {$this->kota_kabupaten}";
    }
}
