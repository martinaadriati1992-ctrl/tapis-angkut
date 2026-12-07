<?php

namespace App\Imports;

use App\Models\Kecelakaan;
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

class KecelakaanImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, WithMultipleSheets
{
    use RemembersRowNumber;

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function model(array $row)
    {
        $kendaraan = $this->resolveKendaraan($row);
        $peranDalamKejadian = $row['peran_dalam_kejadian'] ?? null;
        $tingkatKerusakanKendaraan = $row['tingkat_kerusakan_kendaraan'] ?? null;

        $pengemudiById = isset($row['pengemudi_id'])
            ? Pengemudi::where('kendaraan_id', $kendaraan->id)->find($row['pengemudi_id'])
            : null;
        $pengemudiByNama = isset($row['nama_pengemudi'])
            ? Pengemudi::where('kendaraan_id', $kendaraan->id)
                ->where('nama_pengemudi', $row['nama_pengemudi'])
                ->first()
            : null;

        if (
            isset($row['pengemudi_id'])
            && $pengemudiById === null
        ) {
            $this->failForRow('pengemudi_id', 'Pengemudi tidak ditemukan atau tidak terhubung ke kendaraan');
        }

        if (isset($row['nama_pengemudi']) && $pengemudiByNama === null) {
            $this->failForRow('nama_pengemudi', 'Nama pengemudi tidak ditemukan pada kendaraan yang dipilih');
        }

        if (
            $pengemudiById !== null
            && $pengemudiByNama !== null
            && (string) $pengemudiById->id !== (string) $pengemudiByNama->id
        ) {
            $this->failForRow('pengemudi_id', 'ID pengemudi dan nama pengemudi tidak cocok');
        }

        $pengemudi = $pengemudiById
            ?? $pengemudiByNama
            ?? Pengemudi::where('kendaraan_id', $kendaraan->id)->orderByDesc('id')->first();

        return new Kecelakaan([
            'kendaraan_id' => $kendaraan->id,
            'perusahaan_id' => $kendaraan->perusahaan_id,
            'pengemudi_id' => $pengemudi ? $pengemudi->id : null,
            'lokasi' => $row['lokasi'] ?? null,
            'waktu' => $row['waktu'] ?? null,
            'peran_dalam_kejadian' => $peranDalamKejadian,
            'skor_peran_dalam_kejadian' => $peranDalamKejadian === null
                ? null
                : ($peranDalamKejadian === 'Sebagai Penyebab Kecelakaan' ? 3 : 0),
            'kendaraan_terlibat' => $row['kendaraan_terlibat'] ?? null,
            'status_meninggal_dunia' => $row['status_meninggal_dunia'] ?? null,
            'status_luka_berat' => $row['status_luka_berat'] ?? null,
            'status_luka_ringan' => $row['status_luka_ringan'] ?? null,
            'tingkat_kerusakan_kendaraan' => $tingkatKerusakanKendaraan,
            'skor_tingkat_kerusakan_kendaraan' => $this->vehicleDamageScore($tingkatKerusakanKendaraan),
            'waktu_penyelesaian_kecelakaan' => $row['waktu_penyelesaian_kecelakaan'] ?? null,
        ]);
    }

    public function prepareForValidation(array $row, $index): array
    {
        if (!isset($row['plat_nomor']) && isset($row['plat_nomor_kendaraan'])) {
            $row['plat_nomor'] = $row['plat_nomor_kendaraan'];
        }
        unset($row['plat_nomor_kendaraan']);

        foreach ([
            'pengemudi_id' => ['id_pengemudi', 'driver_id'],
            'nama_pengemudi' => ['pengemudi', 'nama_driver', 'driver_name', 'driver'],
        ] as $column => $aliases) {
            if (!isset($row[$column]) || (is_string($row[$column]) && trim($row[$column]) === '')) {
                foreach ($aliases as $alias) {
                    if (isset($row[$alias]) && trim((string) $row[$alias]) !== '') {
                        $row[$column] = $row[$alias];
                        break;
                    }
                }
            }

            foreach ($aliases as $alias) {
                unset($row[$alias]);
            }
        }

        unset(
            $row['korban'],
            $row['kategori_jumlah_korban'],
            $row['jumlah_korban'],
            $row['jenis_luka_berat'],
            $row['skor_jenis_luka_berat'],
            $row['jml_luka_berat'],
            $row['kategori_jumlah_luka_berat'],
            $row['jumlah_luka_berat'],
            $row['jenis_luka_ringan'],
            $row['skor_jenis_luka_ringan'],
            $row['jml_luka_ringan'],
            $row['kategori_jumlah_luka_ringan'],
            $row['jumlah_luka_ringan']
        );

        foreach ([
            'kendaraan_terlibat' => ['kategori_kendaraan_terlibat', 'kategori_kendaraan_yang_terlibat'],
        ] as $column => $aliases) {
            foreach ($aliases as $alias) {
                if (!isset($row[$column]) && isset($row[$alias])) {
                    $row[$column] = $row[$alias];
                }
                unset($row[$alias]);
            }
        }

        foreach ($row as $column => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $row[$column] = $value === '' ? null : ExcelImportNormalizer::decimal($value);
            } elseif (is_numeric($value) && $column !== 'waktu') {
                $row[$column] = (string) $value;
            }
        }

        if (isset($row['pengemudi_id']) && is_numeric($row['pengemudi_id'])) {
            $id = (float) $row['pengemudi_id'];
            if ($id === (float) (int) $id) {
                $row['pengemudi_id'] = (int) $id;
            }
        }

        $row['waktu'] = ExcelImportNormalizer::dateTime($row['waktu'] ?? null);

        $row['peran_dalam_kejadian'] = $row['peran_dalam_kejadian'] ?? 'Tidak Ada';
        $row['kendaraan_terlibat'] = $this->normalizeVehicleInvolvement(
            $row['kendaraan_terlibat'] ?? null
        ) ?? '0.00';
        $row['status_meninggal_dunia'] = $this->normalizeDeathCount(
            $row['status_meninggal_dunia'] ?? null
        ) ?? '0';
        $row['status_luka_berat'] = $this->normalizeSevereInjuryCount(
            $row['status_luka_berat'] ?? null
        ) ?? '0.0';
        $row['status_luka_ringan'] = $this->normalizeMinorInjuryCount(
            $row['status_luka_ringan'] ?? null
        ) ?? '0.00';
        $row['waktu_penyelesaian_kecelakaan'] = $this->normalizeAccidentResolutionTime(
            $row['waktu_penyelesaian_kecelakaan'] ?? null
        ) ?? '0.00';
        $row['tingkat_kerusakan_kendaraan'] = $this->normalizeVehicleDamage(
            $row['tingkat_kerusakan_kendaraan'] ?? null
        ) ?? 'Tidak Ada';

        return $row;
    }

    public function rules(): array
    {
        return [
            'plat_nomor' => ['required', 'string', 'max:20', Rule::exists('kendaraans', 'plat_nomor')],
            'pengemudi_id' => ['nullable', 'integer', Rule::exists('pengemudis', 'id')],
            'nama_pengemudi' => ['nullable', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'waktu' => ['nullable', 'date_format:Y-m-d H:i:s'],
            'peran_dalam_kejadian' => [
                'nullable',
                Rule::in([
                    'Sebagai Penyebab Kecelakaan',
                    'Sebagai Korban',
                    'Tidak Ada',
                ]),
            ],
            'kendaraan_terlibat' => [
                'nullable',
                'numeric',
                Rule::in(['0.00', '0.30', '0.60', '0.90', '1.20', '1.50', '1.80', '2.25']),
            ],
            'status_meninggal_dunia' => ['nullable', 'integer', Rule::in([0, 1, 2, 3])],
            'status_luka_berat' => [
                'nullable',
                'numeric',
                Rule::in(['0.0', '0.5', '1.0', '1.5']),
            ],
            'status_luka_ringan' => [
                'nullable',
                'numeric',
                Rule::in(['0.00', '0.25', '0.50', '0.75']),
            ],
            'tingkat_kerusakan_kendaraan' => [
                'nullable',
                Rule::in([
                    'Tidak Ada',
                    'Body Lecet/ Penyok',
                    'Body Retak/ Patah',
                    'Chasis Terdorong',
                    'Chasis Retak/ Patah',
                    'Kerusakan <30%',
                    'Kerusakan <70%',
                    'Rusak Berat',
                ]),
            ],
            'waktu_penyelesaian_kecelakaan' => [
                'nullable',
                'numeric',
                Rule::in(['0.00', '0.30', '0.60', '0.90', '1.20', '1.50', '1.80', '2.25']),
            ],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'plat_nomor.required' => 'Isi plat_nomor kendaraan.',
            'plat_nomor.exists' => 'Plat nomor pada file Excel tidak ditemukan.',
            'pengemudi_id.exists' => 'ID pengemudi pada file Excel tidak ditemukan.',
            'waktu.date_format' => 'Waktu kejadian harus mengikuti format tanggal dan waktu yang valid.',
            'peran_dalam_kejadian.in' => 'Peran dalam kejadian tidak valid.',
            'kendaraan_terlibat.in' => 'Kategori kendaraan yang terlibat tidak valid.',
            'status_meninggal_dunia.in' => 'Kategori status meninggal dunia tidak valid.',
            'status_luka_berat.in' => 'Kategori status luka berat tidak valid.',
            'status_luka_ringan.in' => 'Kategori status luka ringan tidak valid.',
            'tingkat_kerusakan_kendaraan.in' => 'Tingkat kerusakan kendaraan tidak valid.',
            'waktu_penyelesaian_kecelakaan.in' => 'Kategori waktu penyelesaian kecelakaan tidak valid.',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'plat_nomor' => 'plat nomor',
            'pengemudi_id' => 'ID pengemudi',
            'nama_pengemudi' => 'nama pengemudi',
            'lokasi' => 'lokasi',
            'waktu' => 'waktu kejadian',
            'peran_dalam_kejadian' => 'peran dalam kejadian',
            'kendaraan_terlibat' => 'kendaraan terlibat',
            'status_meninggal_dunia' => 'status meninggal dunia',
            'status_luka_berat' => 'status luka berat',
            'status_luka_ringan' => 'status luka ringan',
            'tingkat_kerusakan_kendaraan' => 'tingkat kerusakan kendaraan',
            'waktu_penyelesaian_kecelakaan' => 'waktu penyelesaian kecelakaan',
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

    private function normalizeVehicleInvolvement($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        $compactValue = str_replace(' ', '', $normalized);
        $choices = [
            '0.00' => ['tidak ada'],
            '0.30' => ['tunggal', 'tunggal/ kelalaian sendiri', 'tunggal kelalaian sendiri'],
            '0.60' => [
                'tunggal/ kelalaian kendaraan lain',
                'tunggal kelalaian kendaraan lain',
                'tunggal kelalaian pengendara lain',
            ],
            '0.90' => ['tunggal melibatkan fasilitas umum'],
            '1.20' => ['melibatkan 1 kendaraan lain'],
            '1.50' => ['melibatkan 2 kendaraan lain'],
            '1.80' => ['melibatkan s.d 5 kendaraan lain'],
            '2.25' => ['melibatkan >6 kendaraan lain', 'melibatkan >5 kendaraan lain'],
        ];

        if (is_numeric($value)) {
            foreach ($choices as $score => $labels) {
                if ((float) $value === (float) $score) {
                    return $score;
                }
            }
        }

        foreach ($choices as $score => $labels) {
            foreach ($labels as $label) {
                if ($normalized === $label || $compactValue === str_replace(' ', '', $label)) {
                    return $score;
                }
            }
        }

        return trim((string) $value);
    }

    private function normalizeDeathCount($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value) && (float) $value === (float) (int) $value) {
            $score = (int) $value;

            return $score >= 0 && $score <= 3
                ? (string) $score
                : trim((string) $value);
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        $categories = [
            '0' => ['tidak ada'],
            '1' => ['1 s.d 3 korban', '1 s.d 3'],
            '2' => ['4 s.d 7 korban', '4 s.d 7'],
            '3' => ['>7 korban', '>7', 'lebih dari 7 korban'],
        ];

        foreach ($categories as $score => $labels) {
            if ($normalized === $score || in_array($normalized, $labels, true)) {
                return $score;
            }
        }

        return trim((string) $value);
    }

    private function normalizeSevereInjuryCount($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        $categories = [
            '0.0' => ['tidak ada'],
            '0.5' => ['1 s.d 3 korban', '1 s.d 3'],
            '1.0' => ['4 s.d 7 korban', '4 s.d 7'],
            '1.5' => ['>7 korban', '>7', 'lebih dari 7 korban'],
        ];

        if (is_numeric($value)) {
            foreach ($categories as $score => $labels) {
                if ((float) $value === (float) $score) {
                    return $score;
                }
            }
        }

        foreach ($categories as $score => $labels) {
            if (in_array($normalized, $labels, true)) {
                return $score;
            }
        }

        return trim((string) $value);
    }

    private function normalizeMinorInjuryCount($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));
        $categories = [
            '0.00' => ['tidak ada'],
            '0.25' => ['1 s.d 3 korban', '1 s.d 3'],
            '0.50' => ['4 s.d 7 korban', '4 s.d 7'],
            '0.75' => ['>7 korban', '>7', 'lebih dari 7 korban'],
        ];

        if (is_numeric($value)) {
            foreach ($categories as $score => $labels) {
                if ((float) $value === (float) $score) {
                    return $score;
                }
            }
        }

        foreach ($categories as $score => $labels) {
            if (in_array($normalized, $labels, true)) {
                return $score;
            }
        }

        return trim((string) $value);
    }

    private function normalizeVehicleDamage($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            $scores = [
                ['0.00', 'Tidak Ada'],
                ['0.30', 'Body Lecet/ Penyok'],
                ['0.60', 'Body Retak/ Patah'],
                ['0.90', 'Chasis Terdorong'],
                ['1.20', 'Chasis Retak/ Patah'],
                ['1.50', 'Kerusakan <30%'],
                ['1.80', 'Kerusakan <70%'],
                ['2.25', 'Rusak Berat'],
            ];
            foreach ($scores as [$score, $label]) {
                if ((float) $value === (float) $score) {
                    return $label;
                }
            }
        }

        $normalized = strtolower(trim((string) $value));
        $categories = [
            'tidak ada' => 'Tidak Ada',
            'body lecet/ penyok' => 'Body Lecet/ Penyok',
            'body lecet atau penyok' => 'Body Lecet/ Penyok',
            'body retak/ patah' => 'Body Retak/ Patah',
            'body retak atau patah' => 'Body Retak/ Patah',
            'chasis terdorong' => 'Chasis Terdorong',
            'chasis retak/ patah' => 'Chasis Retak/ Patah',
            'chasis retak/patah' => 'Chasis Retak/ Patah',
            'kerusakan <30%' => 'Kerusakan <30%',
            'kerusakan <70%' => 'Kerusakan <70%',
            'rusak berat' => 'Rusak Berat',
            'kerusakan body < 60%' => 'Kerusakan <70%',
            'kerusakan body > 70%' => 'Rusak Berat',
            'rusak parah' => 'Rusak Berat',
        ];

        return $categories[$normalized] ?? trim((string) $value);
    }

    private function vehicleDamageScore(?string $damage): ?string
    {
        if ($damage === null) {
            return null;
        }

        $scores = [
            'Tidak Ada' => '0.00',
            'Body Lecet/ Penyok' => '0.30',
            'Body Retak/ Patah' => '0.60',
            'Chasis Terdorong' => '0.90',
            'Chasis Retak/ Patah' => '1.20',
            'Kerusakan <30%' => '1.50',
            'Kerusakan <70%' => '1.80',
            'Rusak Berat' => '2.25',
        ];

        return $scores[$damage] ?? null;
    }

    private function normalizeAccidentResolutionTime($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(trim((string) $value));
        $categories = [
            '0.00' => ['tidak ada'],
            '0.30' => ['selesai ditempat', 'selesai di tempat'],
            '0.60' => ['<7 hari'],
            '0.90' => ['<2 minggu'],
            '1.20' => ['<1 bulan'],
            '1.50' => ['<3 bulan'],
            '1.80' => ['<6 bulan'],
            '2.25' => ['lainnya'],
        ];

        if (is_numeric($value)) {
            foreach ($categories as $score => $labels) {
                if ((float) $value === (float) $score) {
                    return $score;
                }
            }
        }

        foreach ($categories as $score => $labels) {
            if (in_array($normalized, $labels, true)) {
                return $score;
            }
        }

        return trim((string) $value);
    }

    private function failForRow(string $field, string $message): void
    {
        $rowNumber = $this->getRowNumber();
        throw ValidationException::withMessages([
            $field => "{$message} pada baris Excel {$rowNumber}.",
        ]);
    }
}
