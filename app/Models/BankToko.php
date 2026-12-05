<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankToko extends Model
{
    use HasFactory;

    protected $table = 'bank_toko';

    protected $primaryKey = 'id_bank';

    public $timestamps = false;

    protected $fillable = [
        'nama_bank',
        'no_rekening',
        'atas_nama',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function konfirmasiPembayaran(): HasMany
    {
        return $this->hasMany(KonfirmasiPembayaran::class, 'id_bank', 'id_bank');
    }
}
