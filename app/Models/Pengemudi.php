<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengemudi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kendaraan_id',
        'perusahaan_id',
        'nama_pengemudi',
        'sim',
        'pendidikan',
        'pendidikan_label',
        'pelatihan',
        'sk_jiwa_rohani',
    ];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function kecelakaan(): HasMany
    {
        return $this->hasMany(Kecelakaan::class, 'pengemudi_id');
    }

    public function inspeksi(): HasMany
    {
        return $this->hasMany(Inspeksi::class, 'pengemudi_id');
    }

    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'pengemudi_id');
    }
}
