<?php

namespace App\Imports;

use App\Models\Kecelakaan;
use App\Models\Kendaraan;
use App\Models\Pengemudi;
use App\Models\Pemeriksaan;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithValidation;

class PemeriksaanImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, WithMultipleSheets
{
    use RemembersRowNumber;

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function model(array $row)
    {
        $kendaraan = $this->resolveKendaraan($row);
        $pengemudi = $this->resolvePengemudi($row, $kendaraan);
        $kecelakaan = $this->resolveKecelakaan($row, $kendaraan, $pengemudi);

        return new Pemeriksaan([
            'kendaraan_id' => $kendaraan->id,
            'perusahaan_id' => $kendaraan->perusahaan_id,
            'pengemudi_id' => $pengemudi ? $pengemudi->id : null,
            'kecelakaan_id' => $kecelakaan ? $kecelakaan->id : null,
            'status_penutupan' => $row['status_penutupan'] ?? null,
            'catatan' => $row['catatan'] ?? null,
        ]);
    }

    public function prepareForValidation(array $row, $index): array
    {
        foreach ([
            'lokasi' => 'lokasi_kecelakaan',
            'status_resiko' => 'status_penutupan',
        ] as $legacyColumn => $importColumn) {
            if (!isset($row[$importColumn]) && isset($row[$legacyColumn])) {
                $row[$importColumn] = $row[$legacyColumn];
            }
            unset($row[$legacyColumn]);
        }
        unset(
            $row['kendaraan_id'],
            $row['koreksi'],
            $row['verifikasi'],
            $row['inspeksi_id'],
            $row['temuan_inspeksi'],
            $row['sanksi_inspeksi'],
            $row['sanksi']
        );

        foreach ($row as $column => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $row[$column] = $value === '' ? null : ExcelImportNormalizer::decimal($value);
            } elseif (is_numeric($value) && $column !== 'waktu_kecelakaan') {
                $row[$column] = (string) $value;
            }
        }

        $row['waktu_kecelakaan'] = ExcelImportNormalizer::dateTime($row['waktu_kecelakaan'] ?? null);
        $scoreLabels = [
            'status_penutupan' => [
                'sudah terpenuhi' => 0,
                'sudah sebagian terpenuhi' => 2.5,
                'belum terpenuhi' => 5,
            ],
        ];
        foreach ($scoreLabels as $column => $labels) {
            if (array_key_exists($column, $row)) {
                $row[$column] = $this->normalizeScoreChoice($row[$column], $labels);
            }
        }
        $row['status_penutupan'] = $row['status_penutupan'] ?? '5';

        foreach (['pengemudi_id', 'kecelakaan_id'] as $idColumn) {
            if (isset($row[$idColumn]) && is_numeric($row[$idColumn])) {
                $id = (float) $row[$idColumn];
                if ($id === (float) (int) $id) {
                    $row[$idColumn] = (int) $id;
                }
            }
        }

        return $row;
    }

    public function rules(): array
    {
        return [
            'plat_nomor' => ['required', 'string', 'max:20', Rule::exists('kendaraans', 'plat_nomor')],
            'pengemudi_id' => ['nullable', 'integer', Rule::exists('pengemudis', 'id')],
            'nama_pengemudi' => ['nullable', 'string', 'max:255'],
            'kecelakaan_id' => ['nullable', 'integer', Rule::exists('kecelakaans', 'id')],
            'lokasi_kecelakaan' => ['nullable', 'string', 'max:255'],
            'waktu_kecelakaan' => ['nullable', 'date_format:Y-m-d H:i:s'],
            'status_penutupan' => ['nullable', 'numeric', Rule::in([0, 2.5, 5])],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'plat_nomor.required' => 'Isi plat_nomor kendaraan.',
            'plat_nomor.exists' => 'Plat nomor pada file Excel tidak ditemukan.',
            'pengemudi_id.exists' => 'ID pengemudi pada file Excel tidak ditemukan.',
            'kecelakaan_id.exists' => 'ID kecelakaan pada file Excel tidak ditemukan.',
            'waktu_kecelakaan.date_format' => 'Waktu kecelakaan harus mengikuti format tanggal dan waktu yang valid.',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'plat_nomor' => 'plat nomor',
            'pengemudi_id' => 'ID pengemudi',
            'nama_pengemudi' => 'nama pengemudi',
            'kecelakaan_id' => 'ID kecelakaan',
            'lokasi_kecelakaan' => 'lokasi kecelakaan',
            'waktu_kecelakaan' => 'waktu kecelakaan',
            'status_penutupan' => 'status penutupan',
            'catatan' => 'catatan',
        ];
    }

    private function resolveKendaraan(array $row): Kendaraan
    {
        $kendaraan = isset($row['plat_nomor'])
            ? Kendaraan::where('plat_nomor', $row['plat_nomor'])->first()
            : null;

        if ($kendaraan === null) {
            $this->failForRow('plat_nomor', 'Kendaraan tidak ditemukan');
        }

        return $kendaraan;
    }

    private function resolvePengemudi(array $row, Kendaraan $kendaraan): ?Pengemudi
    {
        $byId = isset($row['pengemudi_id'])
            ? Pengemudi::where('kendaraan_id', $kendaraan->id)->find($row['pengemudi_id'])
            : null;
        $byNama = isset($row['nama_pengemudi'])
            ? Pengemudi::where('kendaraan_id', $kendaraan->id)
                ->where('nama_pengemudi', $row['nama_pengemudi'])
                ->first()
            : null;

        if (isset($row['pengemudi_id']) && $byId === null) {
            $this->failForRow('pengemudi_id', 'Pengemudi tidak ditemukan atau tidak terhubung ke kendaraan');
        }

        if (isset($row['nama_pengemudi']) && $byNama === null) {
            $this->failForRow('nama_pengemudi', 'Nama pengemudi tidak ditemukan pada kendaraan yang dipilih');
        }

        if ($byId !== null && $byNama !== null && (string) $byId->id !== (string) $byNama->id) {
            $this->failForRow('pengemudi_id', 'ID pengemudi dan nama pengemudi tidak cocok');
        }

        return $byId
            ?? $byNama
            ?? Pengemudi::where('kendaraan_id', $kendaraan->id)->orderByDesc('id')->first();
    }

    private function resolveKecelakaan(array $row, Kendaraan $kendaraan, ?Pengemudi $pengemudi): ?Kecelakaan
    {
        $byId = isset($row['kecelakaan_id'])
            ? Kecelakaan::find($row['kecelakaan_id'])
            : null;
        if (isset($row['kecelakaan_id']) && $byId === null) {
            $this->failForRow('kecelakaan_id', 'Data kecelakaan tidak ditemukan');
        }

        $hasLocation = isset($row['lokasi_kecelakaan']) && $row['lokasi_kecelakaan'] !== '';
        $hasTime = isset($row['waktu_kecelakaan']) && $row['waktu_kecelakaan'] !== '';
        if ($hasLocation !== $hasTime) {
            $this->failForRow('lokasi_kecelakaan', 'Lokasi dan waktu kecelakaan harus diisi bersama');
        }

        $byDescription = null;
        if ($hasLocation && $hasTime) {
            $query = Kecelakaan::where('kendaraan_id', $kendaraan->id)
                ->where('lokasi', $row['lokasi_kecelakaan'])
                ->where('waktu', $row['waktu_kecelakaan']);
            if ($pengemudi === null) {
                $query->whereNull('pengemudi_id');
            } else {
                $query->where('pengemudi_id', $pengemudi->id);
            }
            $matches = $query->get();

            if ($matches->isEmpty()) {
                $this->failForRow('lokasi_kecelakaan', 'Kecelakaan dengan kendaraan, pengemudi, lokasi, dan waktu tersebut tidak ditemukan');
            }

            if ($matches->count() > 1) {
                $this->failForRow('lokasi_kecelakaan', 'Identitas kecelakaan tidak unik; data kecelakaan perlu dibedakan');
            }

            $byDescription = $matches->first();
        }

        if (
            $byId !== null
            && $byDescription !== null
            && (string) $byId->id !== (string) $byDescription->id
        ) {
            $this->failForRow('kecelakaan_id', 'ID dan identitas kecelakaan tidak cocok');
        }

        $kecelakaan = $byId ?? $byDescription;
        if ($kecelakaan === null) {
            return null;
        }

        if (
            (string) $kecelakaan->kendaraan_id !== (string) $kendaraan->id
            || (
                $kecelakaan->pengemudi_id !== null
                && (
                    $pengemudi === null
                    || (string) $kecelakaan->pengemudi_id !== (string) $pengemudi->id
                )
            )
        ) {
            $this->failForRow('kecelakaan_id', 'Kecelakaan tidak sesuai dengan kendaraan atau pengemudi');
        }

        return $kecelakaan;
    }

    private function failForRow(string $field, string $message): void
    {
        $rowNumber = $this->getRowNumber();
        throw ValidationException::withMessages([
            $field => "{$message} pada baris Excel {$rowNumber}.",
        ]);
    }

    private function normalizeScoreChoice($value, array $labels)
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $normalized = strtolower(trim((string) $value));
        if (array_key_exists($normalized, $labels)) {
            return (string) $labels[$normalized];
        }

        if (is_numeric($value) && (float) $value === (float) (int) $value) {
            return (string) (int) $value;
        }

        return $normalized;
    }

}
