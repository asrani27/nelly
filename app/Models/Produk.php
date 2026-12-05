<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'kode_produk',
        'nama_produk',
        'harga',
        'stok',
        'berat_gram',
        'deskripsi',
        'gambar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'berat_gram' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the category of the product.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * Get the order details for the product.
     */
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    /**
     * Get the clustering details for the product.
     */
    public function clusteringDetail(): HasMany
    {
        return $this->hasMany(ClusteringDetail::class, 'id_produk', 'id_produk');
    }

    /**
     * Format price to Rupiah.
     */
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp '.number_format((float) $this->harga, 0, ',', '.');
    }

    /**
     * Get product image url.
     */
    public function getGambarUrlAttribute(): string
    {
        if (! empty($this->gambar)) {
            if (str_starts_with($this->gambar, 'http')) {
                return $this->gambar;
            }

            return asset('storage/'.$this->gambar);
        }

        return asset('images/default-bakery.jpg');
    }
}
