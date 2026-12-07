<?php

namespace App\Support;

class StatusResiko
{
    public static function labelDariSkorPenutupan($skor): string
    {
        if ($skor === null || (is_string($skor) && trim($skor) === '')) {
            return '-';
        }

        $labels = [
            '0.0' => 'Sudah Terpenuhi',
            '2.5' => 'Sudah Sebagian Terpenuhi',
            '5.0' => 'Belum Terpenuhi',
        ];

        $normalizedScore = is_numeric($skor)
            ? number_format((float) $skor, 1, '.', '')
            : (string) $skor;

        return $labels[$normalizedScore] ?? (string) $skor;
    }

    public static function dariPersentase(float $persentase): array
    {
        $nilai = (int) round($persentase);

        if ($nilai <= 10) {
            return [
                'label' => 'Aman',
                'class' => 'bg-success text-white',
                'color' => '#198754',
            ];
        }

        if ($nilai <= 55) {
            return [
                'label' => 'Cukup Baik',
                'class' => 'bg-primary text-white',
                'color' => '#0d6efd',
            ];
        }

        if ($nilai <= 85) {
            return [
                'label' => 'Cukup Beresiko',
                'class' => 'bg-warning text-dark',
                'color' => '#ffc107',
            ];
        }

        return [
            'label' => 'Sangat Beresiko',
            'class' => 'bg-danger text-white',
            'color' => '#dc3545',
        ];
    }
}
