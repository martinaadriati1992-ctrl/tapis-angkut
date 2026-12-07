<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Nicolaslopezj\Searchable\SearchableTrait;

class Perusahaan extends Model
{
    use HasFactory;
    use SearchableTrait;

    protected $guarded = [];

    protected $casts = [
        'status_smkpau_perusahaan' => 'integer',
    ];

    protected $searchable = [
        'columns' => [
            'nama_perusahaan' => 10,
        ],
    ];

    public function getStatusSmkpauLabelAttribute(): string
    {
        return match ((string) ($this->attributes['status_smkpau_perusahaan'] ?? '')) {
            '0', 'Lulus' => 'Lulus',
            '2', 'Perbaikan' => 'Perbaikan',
            '4', '10', 'Belum Mengajukan', 'Tidak terdaftar' => 'Belum Mengajukan',
            default => '-',
        };
    }

    public function kendaraan(): HasMany
    {
        return $this->hasMany(Kendaraan::class, 'perusahaan_id', 'id');
    }

    public function kecelakaan(): HasMany
    {
        return $this->hasMany(Kecelakaan::class, 'perusahaan_id', 'id');
    }

    public function inspeksi(): HasMany
    {
        return $this->hasMany(Inspeksi::class, 'perusahaan_id', 'id');
    }

    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'perusahaan_id', 'id');
    }
}
