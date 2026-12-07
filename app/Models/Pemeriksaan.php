<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $casts = [
        'status_penutupan' => 'decimal:1',
    ];

    protected $fillable = [
        'kendaraan_id',
        'perusahaan_id',
        'pengemudi_id',
        'kecelakaan_id',
        'status_penutupan',
        'catatan',       
    ];

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    public function pengemudi(): BelongsTo
    {
        return $this->belongsTo(Pengemudi::class, 'pengemudi_id');
    }

    public function kecelakaan(): BelongsTo
    {
        return $this->belongsTo(Kecelakaan::class, 'kecelakaan_id');
    }
}
