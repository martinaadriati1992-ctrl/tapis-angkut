<?php

namespace App\Imports;

use App\Models\Kendaraan;
use App\Models\Pengemudi;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithValidation;

class PengemudiImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, WithMultipleSheets
{
    use RemembersRowNumber;

    private const PENDIDIKAN_SCORES = [
        'Tidak Ada' => 2,
        'SD' => 0.5,
        'SMP' => 0.5,
        'SMA' => 1,
        'Sarjana' => 0,
    ];

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function isEmptyWhen(array $row): bool
    {
        $kendaraanId = trim((string) ($row['kendaraan_id'] ?? ''));
        if ($kendaraanId !== '') {
            return false;
        }

        $platNomor = trim((string) ($row['plat_nomor'] ?? ''));
        return $platNomor === ''
            || !Kendaraan::where('plat_nomor', $platNomor)->exists();
    }

    public function model(array $row)
    {
        $kendaraanById = isset($row['kendaraan_id'])
            ? Kendaraan::find($row['kendaraan_id'])
            : null;
        $kendaraanByPlat = isset($row['plat_nomor'])
            ? Kendaraan::where('plat_nomor', $row['plat_nomor'])->first()
            : null;

        if (
            $kendaraanById !== null
            && $kendaraanByPlat !== null
            && (string) $kendaraanById->id !== (string) $kendaraanByPlat->id
        ) {
            $rowNumber = $this->getRowNumber();
            throw ValidationException::withMessages([
                'kendaraan_id' => "ID kendaraan dan plat nomor tidak cocok pada baris Excel {$rowNumber}.",
            ]);
        }

        $kendaraan = $kendaraanById ?? $kendaraanByPlat;

        $pendidikanLabel = $row['pendidikan'] ?? null;

        return new Pengemudi([
            'kendaraan_id' => $kendaraan?->id,
            'perusahaan_id' => $kendaraan?->perusahaan_id,
            'nama_pengemudi' => $row['nama_pengemudi'] ?? null,
            'sim' => $row['sim'],
            'pendidikan' => $pendidikanLabel === null ? null : self::PENDIDIKAN_SCORES[$pendidikanLabel],
            'pendidikan_label' => $pendidikanLabel,
            'pelatihan' => $row['pelatihan'],
            'sk_jiwa_rohani' => $row['sk_jiwa_rohani'],
        ]);
    }

    public function prepareForValidation(array $row, $index): array
    {
        foreach ($row as $column => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $row[$column] = $value === '' ? null : $value;
            }
        }
        $pendidikanKosong = !isset($row['pendidikan']);
        $pelatihanKosong = !isset($row['pelatihan']);
        $suratKosong = !isset($row['sk_jiwa_rohani']);

        if (isset($row['kendaraan_id']) && is_numeric($row['kendaraan_id'])) {
            $kendaraanId = (float) $row['kendaraan_id'];
            if ($kendaraanId === (float) (int) $kendaraanId) {
                $row['kendaraan_id'] = (int) $kendaraanId;
            }
        }

        $row['sim'] = $this->normalizeChoice($row['sim'] ?? null, [
            '0' => ['sesuai', 'a umum', 'aumum', 'b1 umum', 'b1umum', 'b2 umum', 'b2umum'],
            '4' => ['tidak sesuai', 'tidaksesuai', '10', '10.0'],
        ]);
        $pendidikan = strtolower(trim((string) ($row['pendidikan'] ?? '')));
        $row['pendidikan'] = in_array($pendidikan, ['4', '4.0', 'lainnya'], true)
            ? null
            : $this->normalizeChoice($row['pendidikan'] ?? null, [
                'Tidak Ada' => ['tidak ada', 'tidakada'],
                'SD' => ['sd', '0', '0.0'],
                'SMP' => ['smp', '1', '1.0'],
                'SMA' => ['sma', 'smk', 'sma/smk', '2', '2.0'],
                'Sarjana' => ['sarjana', 's1', '3', '3.0'],
            ]);
        $pelatihan = strtolower(trim((string) ($row['pelatihan'] ?? '')));
        $row['pelatihan'] = $pelatihan === 'ada'
            ? null
            : $this->normalizeChoice($row['pelatihan'] ?? null, [
                '3' => ['tidak ada', 'tidakada', '10', '10.0'],
                '2' => ['1x', '1x dalam 1 tahun'],
                '1' => ['2x', '2x dalam 1 tahun'],
                '0' => ['>2x', '>2x dalam 1 tahun', 'lebih dari 2x', 'lebih dari 2x dalam 1 tahun'],
            ]);
        $suratKeterangan = strtolower(trim((string) ($row['sk_jiwa_rohani'] ?? '')));
        $row['sk_jiwa_rohani'] = $suratKeterangan === 'ada'
            ? null
            : $this->normalizeChoice($row['sk_jiwa_rohani'] ?? null, [
                '3' => ['tidak ada', 'tidakada', '3.0'],
                '1.5' => ['baik salah satu'],
                '0' => ['baik semua', '0.0'],
            ]);
        $row['sim'] = $row['sim'] ?? '4';
        if ($pendidikanKosong) {
            $row['pendidikan'] = 'Tidak Ada';
        }
        if ($pelatihanKosong) {
            $row['pelatihan'] = '3';
        }
        if ($suratKosong) {
            $row['sk_jiwa_rohani'] = '3';
        }

        return $row;
    }

    public function rules(): array
    {
        return [
            'kendaraan_id' => ['nullable', 'integer', Rule::exists('kendaraans', 'id')],
            'plat_nomor' => [
                'nullable',
                'string',
                'max:20',
            ],
            'nama_pengemudi' => ['nullable', 'string', 'max:255'],
            'sim' => ['required', 'in:0,4'],
            'pendidikan' => ['nullable', 'in:Tidak Ada,SD,SMP,SMA,Sarjana'],
            'pelatihan' => ['nullable', 'in:0,1,2,3'],
            'sk_jiwa_rohani' => ['nullable', 'in:0,1.5,3'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'kendaraan_id.exists' => 'ID kendaraan pada file Excel tidak ditemukan.',
            'sim.required' => 'Status SIM wajib diisi.',
            'sim.in' => 'Status SIM harus Sesuai atau Tidak Sesuai.',
            'pendidikan.in' => 'Pendidikan harus Tidak Ada, SD, SMP, SMA, atau Sarjana.',
            'pelatihan.in' => 'Pelatihan harus Tidak Ada, 1x, 2x, atau lebih dari 2x dalam 1 Tahun.',
            'sk_jiwa_rohani.in' => 'Surat keterangan harus Tidak Ada, Baik Salah Satu, atau Baik Semua.',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'kendaraan_id' => 'ID kendaraan',
            'plat_nomor' => 'plat nomor',
            'nama_pengemudi' => 'nama pengemudi',
            'sim' => 'status SIM',
            'pendidikan' => 'pendidikan',
            'pelatihan' => 'status pelatihan',
            'sk_jiwa_rohani' => 'status surat keterangan',
        ];
    }

    private function normalizeChoice($value, array $choices): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        if (preg_match('/^\d+,\d+$/', $normalized) === 1) {
            $normalized = str_replace(',', '.', $normalized);
        }
        $compactValue = str_replace(' ', '', $normalized);

        foreach ($choices as $canonical => $aliases) {
            $compactAliases = array_map(function ($alias) {
                return str_replace(' ', '', $alias);
            }, $aliases);

            if (
                $normalized === strtolower($canonical)
                || (is_numeric($normalized) && is_numeric($canonical) && (float) $normalized === (float) $canonical)
                || in_array($normalized, $aliases, true)
                || in_array($compactValue, $compactAliases, true)
            ) {
                return (string) $canonical;
            }
        }

        return trim((string) $value);
    }
}
