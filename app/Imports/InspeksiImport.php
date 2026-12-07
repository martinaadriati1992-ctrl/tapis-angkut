<?php

namespace App\Imports;

use App\Models\Inspeksi;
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

class InspeksiImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, WithMultipleSheets
{
    use RemembersRowNumber;

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function model(array $row)
    {
        $kendaraan = $this->resolveKendaraan($row);
        $pengemudi = Pengemudi::where('kendaraan_id', $kendaraan->id)->orderByDesc('id')->first();

        return new Inspeksi([
            'kendaraan_id' => $kendaraan->id,
            'perusahaan_id' => $kendaraan->perusahaan_id,
            'pengemudi_id' => $pengemudi ? $pengemudi->id : null,
            'temuan' => $row['temuan'] ?? null,
            'sanksi_label' => $row['sanksi'] ?? null,
            'inspeksi_label' => $row['inspeksi_label'] ?? null,
        ]);
    }

    public function prepareForValidation(array $row, $index): array
    {
        foreach ($row as $column => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $row[$column] = $value === '' ? null : ExcelImportNormalizer::decimal($value);
            } elseif (is_numeric($value)) {
                $row[$column] = (string) $value;
            }
        }

        if (isset($row['kendaraan_id']) && is_numeric($row['kendaraan_id'])) {
            $id = (float) $row['kendaraan_id'];
            if ($id === (float) (int) $id) {
                $row['kendaraan_id'] = (int) $id;
            }
        }

        $row['sanksi'] = $this->normalizeSanksi($row['sanksi'] ?? null);
        $row['inspeksi_label'] = $this->normalizeInspeksiLabel($row['inspeksi_label'] ?? null);
        $row['temuan'] = $this->normalizeTemuan($row['temuan'] ?? null) ?? 'Pelanggaran Berat';
        $row['sanksi'] = $row['sanksi'] ?? 'Tilang dan Dilarang Operasional';
        $row['inspeksi_label'] = $row['inspeksi_label'] ?? 'Tidak Pernah Inspeksi';

        return $row;
    }

    public function rules(): array
    {
        return [
            'kendaraan_id' => ['nullable', 'integer', Rule::exists('kendaraans', 'id')],
            'plat_nomor' => [
                'required_without:kendaraan_id',
                'nullable',
                'string',
                'max:20',
                Rule::exists('kendaraans', 'plat_nomor'),
            ],
            'temuan' => ['nullable', 'string', 'max:255'],
            'inspeksi_label' => ['nullable', 'string', 'max:100', Rule::in([
                'Tidak Pernah Inspeksi',
                '< Jadwal Keberangkatan/ Kedatangan',
                '> Jadwal Keberangkatan/ Kedatangan',
                'Setiap Keberangkatan/ Kedatangan',
            ])],
            'sanksi' => ['nullable', 'string', Rule::in(array_keys(Inspeksi::SANKSI_SCORES))],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'kendaraan_id.exists' => 'ID kendaraan pada file Excel tidak ditemukan.',
            'plat_nomor.required_without' => 'Isi kendaraan_id atau plat_nomor.',
            'plat_nomor.exists' => 'Plat nomor kendaraan tidak ditemukan.',
            'inspeksi_label.in' => 'Intensitas inspeksi internal harus sesuai dengan pilihan yang tersedia.',
            'sanksi.in' => 'Sanksi inspeksi harus sesuai dengan pilihan yang tersedia.',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'kendaraan_id' => 'ID kendaraan',
            'plat_nomor' => 'plat nomor',
            'temuan' => 'temuan inspeksi',
            'inspeksi_label' => 'intensitas inspeksi internal',
            'sanksi' => 'sanksi inspeksi',
        ];
    }

    private function resolveKendaraan(array $row): Kendaraan
    {
        $byId = isset($row['kendaraan_id'])
            ? Kendaraan::find($row['kendaraan_id'])
            : null;

        if (isset($row['kendaraan_id']) && $byId === null) {
            $this->failForRow('kendaraan_id', 'Kendaraan tidak ditemukan');
        }

        $byPlate = isset($row['plat_nomor'])
            ? Kendaraan::where('plat_nomor', $row['plat_nomor'])->first()
            : null;
        if (isset($row['plat_nomor']) && $byPlate === null) {
            $this->failForRow('plat_nomor', 'Kendaraan tidak ditemukan');
        }

        if ($byId !== null && $byPlate !== null && (string) $byId->id !== (string) $byPlate->id) {
            $this->failForRow('plat_nomor', 'ID kendaraan dan plat nomor tidak cocok');
        }

        $kendaraan = $byId ?? $byPlate;
        if ($kendaraan === null) {
            $this->failForRow('kendaraan_id', 'Kendaraan tidak ditemukan');
        }

        return $kendaraan;
    }

    private function normalizeSanksi($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        $labels = [
            '10.5' => 'Tilang dan Dilarang Operasional',
            'tilang dan dilarang operasional' => 'Tilang dan Dilarang Operasional',
            '15' => 'Dilarang Operasional',
            '7.5' => 'Dilarang Operasional',
            'dilarang operasional' => 'Dilarang Operasional',
            '10' => 'Peringatan/ Tilang',
            '5' => 'Peringatan/ Tilang',
            'peringatan/ tilang' => 'Peringatan/ Tilang',
            'peringatan/tilang' => 'Peringatan/ Tilang',
            '0' => 'Diizinkan Operasional',
            'diizinkan operasional' => 'Diizinkan Operasional',
        ];

        return $labels[$normalized] ?? trim((string) $value);
    }

    private function normalizeTemuan($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            foreach (Inspeksi::TEMUAN_SCORES as $label => $score) {
                if ((float) $value === (float) $score) {
                    return $label;
                }
            }
        }

        return trim((string) $value);
    }

    private function normalizeInspeksiLabel($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        $compact = str_replace(' ', '', $normalized);

        return [
            'tidak pernah inspeksi' => 'Tidak Pernah Inspeksi',
            '2' => 'Tidak Pernah Inspeksi',
            '2.0' => 'Tidak Pernah Inspeksi',
            '< jadwal keberangkatan/ kedatangan' => '< Jadwal Keberangkatan/ Kedatangan',
            '<jadwal keberangkatan/kedatangan' => '< Jadwal Keberangkatan/ Kedatangan',
            '1' => '< Jadwal Keberangkatan/ Kedatangan',
            '1.0' => '< Jadwal Keberangkatan/ Kedatangan',
            '> jadwal keberangkatan/ kedatangan' => '> Jadwal Keberangkatan/ Kedatangan',
            '>jadwal keberangkatan/kedatangan' => '> Jadwal Keberangkatan/ Kedatangan',
            'setiap keberangkatan/ kedatangan' => 'Setiap Keberangkatan/ Kedatangan',
            '0' => 'Setiap Keberangkatan/ Kedatangan',
            '0.0' => 'Setiap Keberangkatan/ Kedatangan',
        ][$normalized] ?? [
            '<jadwalkeberangkatan/kedatangan' => '< Jadwal Keberangkatan/ Kedatangan',
            '>jadwalkeberangkatan/kedatangan' => '> Jadwal Keberangkatan/ Kedatangan',
            'setiapkeberangkatan/kedatangan' => 'Setiap Keberangkatan/ Kedatangan',
        ][$compact] ?? trim((string) $value);
    }

    private function failForRow(string $field, string $message): void
    {
        $rowNumber = $this->getRowNumber();
        throw ValidationException::withMessages([
            $field => "{$message} pada baris Excel {$rowNumber}.",
        ]);
    }
}
