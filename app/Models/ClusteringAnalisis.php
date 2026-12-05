<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClusteringAnalisis extends Model
{
    use HasFactory;

    protected $table = 'clustering_analisis';

    protected $primaryKey = 'id_analisis';

    public $timestamps = false;

    protected $fillable = [
        'tanggal_proses',
        'periode_mulai',
        'periode_selesai',
        'jumlah_iterasi',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_proses' => 'datetime',
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'jumlah_iterasi' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh', 'id_user');
    }

    public function clusteringDetail(): HasMany
    {
        return $this->hasMany(ClusteringDetail::class, 'id_analisis', 'id_analisis');
    }
}
