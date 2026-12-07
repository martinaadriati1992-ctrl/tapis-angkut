<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Nicolaslopezj\Searchable\SearchableTrait;

class Kendaraan extends Model
{
    use HasFactory;
    use SearchableTrait;

    protected $guarded = [];
    protected $casts = [
        'jenis_kendaraan' => 'decimal:1',
        'umur_kendaraan' => 'decimal:1',
        'trayek' => 'decimal:1',
        'service' => 'decimal:1',
        'jarak_tempuh' => 'decimal:1',
        'tanggal_akhir_kps' => 'date:Y-m-d',
        'tanggal_akhir_blue' => 'date:Y-m-d',
        'status_kps' => 'integer',
        'status_blue' => 'integer',
    ];

    protected $searchable = [
        'columns' => [
            'plat_nomor' => 10,
        ],
    ];

    public function getStatusKpsLabelAttribute(): string
    {
        return $this->getStatusLabel('status_kps', 'status_kps_label');
    }

    public function setStatusKpsAttribute($value): void
    {
        $this->setStatusScoreAndLabel('status_kps', 'status_kps_label', $value);
    }

    public function getStatusBlueLabelAttribute(): string
    {
        return $this->getStatusLabel('status_blue', 'status_blue_label');
    }

    public function setStatusBlueAttribute($value): void
    {
        $this->setStatusScoreAndLabel('status_blue', 'status_blue_label', $value);
    }

    private function getStatusLabel(string $scoreAttribute, string $labelAttribute): string
    {
        $label = trim((string) ($this->attributes[$labelAttribute] ?? ''));
        if ($label !== '') {
            return $label;
        }

        $score = $this->attributes[$scoreAttribute] ?? null;
        if ($score === null) {
            return '-';
        }

        return [
            0 => '0 hari keterlambatan',
            5 => '>15 hari keterlambatan',
            10 => 'Tidak Ada',
        ][(int) $score] ?? (string) $score;
    }

    private function setStatusScoreAndLabel(string $scoreAttribute, string $labelAttribute, $value): void
    {
        $scores = [
            'Tidak Ada' => 10,
            '>30 hari keterlambatan' => 10,
            '>15 hari keterlambatan' => 5,
            '0 hari keterlambatan' => 0,
        ];

        if ($value === null || $value === '') {
            $this->attributes[$scoreAttribute] = null;
            $this->attributes[$labelAttribute] = null;

            return;
        }

        if (is_numeric($value) && (float) $value === (float) (int) $value) {
            $score = (int) $value;
            $labelsByScore = [
                0 => '0 hari keterlambatan',
                5 => '>15 hari keterlambatan',
                10 => 'Tidak Ada',
            ];
            if (array_key_exists($score, $labelsByScore)) {
                $this->attributes[$scoreAttribute] = $score;
                $this->attributes[$labelAttribute] = $labelsByScore[$score];

                return;
            }
        }

        if (!array_key_exists($value, $scores)) {
            throw new \InvalidArgumentException('Pilihan status perizinan tidak valid.');
        }

        $this->attributes[$scoreAttribute] = $scores[$value];
        $this->attributes[$labelAttribute] = $value;
    }

    public function getSisaMasaBerlakuKpsAttribute(): ?int
    {
        return $this->hitungSisaMasaBerlaku($this->tanggal_akhir_kps);
    }

    public function getSisaMasaBerlakuKpsLabelAttribute(): string
    {
        return $this->formatSisaMasaBerlaku($this->sisa_masa_berlaku_kps);
    }

    public function getSisaMasaBerlakuBlueAttribute(): ?int
    {
        return $this->hitungSisaMasaBerlaku($this->tanggal_akhir_blue);
    }

    public function getSisaMasaBerlakuBlueLabelAttribute(): string
    {
        return $this->formatSisaMasaBerlaku($this->sisa_masa_berlaku_blue);
    }

    private function hitungSisaMasaBerlaku($tanggalAkhir): ?int
    {
        if ($tanggalAkhir === null) {
            return null;
        }

        return Carbon::today()->diffInDays(
            Carbon::parse($tanggalAkhir)->startOfDay(),
            false
        );
    }

    private function formatSisaMasaBerlaku(?int $days): string
    {
        return $days === null ? '-' : $days . ' hari';
    }

    public function getJenisKendaraanLabelAttribute(): string
    {
        $value = $this->attributes['jenis_kendaraan'] ?? null;
        if ($value === null || trim((string) $value) === '') {
            return '-';
        }

        return [
            '0.5' => 'Minibus/Truk 1.1',
            '1' => 'Medium Bus/Truk 1.2',
            '1.5' => 'Big Bus/Truk 11.2/Truk 1.22',
            '2.5' => 'Tidak Ada / Lainnya',
        ][(string) (float) $value] ?? (string) $value;
    }

    public function getUmurKendaraanLabelAttribute(): string
    {
        $value = $this->attributes['umur_kendaraan'] ?? null;
        if ($value === null || trim((string) $value) === '') {
            return '-';
        }

        return [
            '0' => '<5 Tahun',
            '1.5' => '5 s.d <10 Tahun',
            '2.5' => '10 s.d <15 Tahun',
            '3.5' => 'Tidak Ada / Lainnya',
        ][(string) (float) $value] ?? (string) $value;
    }

    public function getTrayekLabelAttribute(): string
    {
        $value = $this->attributes['trayek'] ?? null;
        if ($value === null || trim((string) $value) === '') {
            return '-';
        }

        return [
            '1' => 'AKDP',
            '2.5' => 'AKAP',
            '4' => 'Tidak Ada / Lainnya',
        ][(string) (float) $value] ?? (string) $value;
    }

    public function getServiceLabelAttribute(): string
    {
        $value = $this->attributes['service'] ?? null;
        if ($value === null || trim((string) $value) === '') {
            return '-';
        }

        return [
            '0' => '12x',
            '1' => '9x',
            '2' => '6x',
            '3' => '3x',
            '3.5' => '1x',
            '4' => 'Tidak Pernah / Lainnya',
        ][(string) (float) $value] ?? (string) $value;
    }

    public function getJarakTempuhLabelAttribute(): string
    {
        $value = $this->attributes['jarak_tempuh'] ?? null;
        if ($value === null || trim((string) $value) === '') {
            return '-';
        }

        return [
            '1' => '<5.475 km',
            '1.5' => '<10.950 km',
            '2' => '<21.900 km',
            '2.5' => '<48.800 km',
            '3' => '<87.600 km',
            '3.5' => '<131.400 km',
            '4' => 'Lainnya',
        ][(string) (float) $value] ?? (string) $value;
    }

    /**
     * Get the perusahaan that owns the Kendaraan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id')->withDefault([
            'nama_perusahaan' => 'Belum ada data perusahaan',
        ]);
    }

    public function kecelakaan(): HasMany
    {
        return $this->hasMany(Kecelakaan::class, 'kendaraan_id');
    }

    public function pengemudis(): HasMany
    {
        return $this->hasMany(Pengemudi::class, 'kendaraan_id');
    }

    public function inspeksis(): HasMany
    {
        return $this->hasMany(Inspeksi::class, 'kendaraan_id');
    }

    public function inspeksiTerbaru(): HasOne
    {
        return $this->hasOne(Inspeksi::class, 'kendaraan_id')->latestOfMany();
    }

    public function kecelakaanTerbaru(): HasOne
    {
        return $this->hasOne(Kecelakaan::class, 'kendaraan_id')->latestOfMany();
    }

    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'kendaraan_id');
    }
}
