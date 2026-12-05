<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClusteringDetail extends Model
{
    use HasFactory;

    protected $table = 'clustering_detail';

    protected $primaryKey = 'id_detail_cluster';

    public $timestamps = false;

    protected $fillable = [
        'id_analisis',
        'id_produk',
        'total_terjual',
        'frekuensi_transaksi',
        'cluster_kategori',
    ];

    protected function casts(): array
    {
        return [
            'total_terjual' => 'integer',
            'frekuensi_transaksi' => 'integer',
        ];
    }

    public function analisis(): BelongsTo
    {
        return $this->belongsTo(ClusteringAnalisis::class, 'id_analisis', 'id_analisis');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function getClusterBadgeAttribute(): string
    {
        return match ($this->cluster_kategori) {
            'Sangat Laku' => '<span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Sangat Laku</span>',
            'Laku' => '<span class="badge bg-primary"><i class="bi bi-graph-up me-1"></i>Laku</span>',
            'Kurang Laku' => '<span class="badge bg-secondary"><i class="bi bi-arrow-down-circle me-1"></i>Kurang Laku</span>',
            default => '<span class="badge bg-light text-dark">'.e($this->cluster_kategori).'</span>',
        };
    }
}
