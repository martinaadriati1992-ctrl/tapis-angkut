<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kecelakaan extends Model
{
    use HasFactory;

    protected $casts = [
        'kendaraan_terlibat' => 'decimal:2',
        'skor_peran_dalam_kejadian' => 'integer',
        'status_meninggal_dunia' => 'integer',
        'status_luka_berat' => 'decimal:1',
        'status_luka_ringan' => 'decimal:2',
        'skor_tingkat_kerusakan_kendaraan' => 'decimal:2',
        'waktu_penyelesaian_kecelakaan' => 'decimal:2',
    ];

    protected $fillable = [
        'kendaraan_id',
        'perusahaan_id',
        'pengemudi_id',
        'lokasi',
        'waktu',
        'peran_dalam_kejadian',
        'skor_peran_dalam_kejadian',
        'kendaraan_terlibat',
        'status_meninggal_dunia',
        'status_luka_berat',
        'status_luka_ringan',
        'tingkat_kerusakan_kendaraan',
        'skor_tingkat_kerusakan_kendaraan',
        'waktu_penyelesaian_kecelakaan',
    ];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function pengemudi(): BelongsTo
    {
        return $this->belongsTo(Pengemudi::class, 'pengemudi_id');
    }

    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'kecelakaan_id');
    }
}
