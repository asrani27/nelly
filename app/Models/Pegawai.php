<?php

namespace App\Models;

use Database\Factories\PegawaiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    /** @use HasFactory<PegawaiFactory> */
    use HasFactory;

    protected $table = 'pegawai';

    protected $primaryKey = 'id_pegawai';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'aktif',
    ];

    protected $fillable = [
        'kode_pegawai',
        'nama_pegawai',
        'jabatan',
        'telepon',
        'alamat',
        'tgl_masuk',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array{tgl_masuk: string, created_at: string, updated_at: string}
     */
    protected function casts(): array
    {
        return [
            'tgl_masuk' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
