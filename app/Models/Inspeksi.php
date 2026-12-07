<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inspeksi extends Model
{
    use HasFactory;

    public const TEMUAN_SCORES = [
        'Pelanggaran Berat' => 7.5,
        'Pelanggaran (2 Unsur) Administrasi dan Teknis Utama/ Administrasi dan Teknis Penunjang/ Teknis Utama dan Teknis Penunjang' => 5,
        'Pelanggaran (1 Unsur) Administrasi/ Teknis Utama/ Teknis Penunjang' => 2.5,
        'Tidak Ada Pelanggaran' => 0,
    ];

    public const SANKSI_SCORES = [
        'Tilang dan Dilarang Operasional' => 10.5,
        'Dilarang Operasional' => 7.5,
        'Peringatan/ Tilang' => 5,
        'Diizinkan Operasional' => 0,
    ];

    protected $casts = [
        'sanksi' => 'float',
        'inspeksi' => 'integer',
        'temuan_score' => 'float',
    ];

    protected $fillable = [
        'kendaraan_id',
        'perusahaan_id',
        'pengemudi_id',
        'temuan',
        'sanksi',
        'sanksi_label',
        'inspeksi',
        'inspeksi_label',
    ];

    public function setTemuanAttribute($value): void
    {
        $this->attributes['temuan'] = $value === '' ? null : $value;
        $this->attributes['temuan_score'] = $value === null || $value === ''
            ? null
            : (self::TEMUAN_SCORES[$value] ?? null);
    }

    public function setSanksiLabelAttribute($value): void
    {
        if ($value !== null && $value !== '' && ! array_key_exists($value, self::SANKSI_SCORES)) {
            throw new \InvalidArgumentException('Pilihan sanksi tidak valid.');
        }

        $this->attributes['sanksi_label'] = $value === '' ? null : $value;
        $this->attributes['sanksi'] = $value === '' || $value === null
            ? null
            : self::SANKSI_SCORES[$value];
    }

    public function setInspeksiLabelAttribute($value): void
    {
        $scores = [
            'Tidak Pernah Inspeksi' => 2,
            '< Jadwal Keberangkatan/ Kedatangan' => 1,
            '> Jadwal Keberangkatan/ Kedatangan' => 1,
            'Setiap Keberangkatan/ Kedatangan' => 0,
        ];

        if ($value !== null && $value !== '' && ! array_key_exists($value, $scores)) {
            throw new \InvalidArgumentException('Pilihan intensitas inspeksi tidak valid.');
        }

        $this->attributes['inspeksi_label'] = $value === '' ? null : $value;
        $this->attributes['inspeksi'] = $value === '' || $value === null ? null : $scores[$value];
    }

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

}
