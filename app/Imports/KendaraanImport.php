<?php

namespace App\Imports;

use App\Models\Kendaraan;
use App\Models\Perusahaan;
use DateTimeImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Events\ImportFailed;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class KendaraanImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, WithEvents, WithMultipleSheets
{
    use RemembersRowNumber;

    private $fotoKendaraanByRow = [];
    private $storedFotoKendaraan = [];
    private $referencedFotoKendaraan = [];
    private array $perusahaanByNormalizedName = [];
    private bool $perusahaanLookupLoaded = false;

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => [$this, 'beforeSheet'],
            AfterImport::class => [$this, 'afterImport'],
            ImportFailed::class => [$this, 'importFailed'],
        ];
    }

    public function beforeSheet(BeforeSheet $event): void
    {
        $this->fotoKendaraanByRow = [];
        $worksheet = $event->sheet->getDelegate();

        foreach ($worksheet->getDrawingCollection() as $drawing) {
            [, $row] = Coordinate::coordinateFromString($drawing->getCoordinates());
            $row = (int) $row;

            if ($row < 2) {
                continue;
            }

            if (isset($this->fotoKendaraanByRow[$row])) {
                throw ValidationException::withMessages([
                    'foto_kendaraan' => "Baris Excel {$row} memiliki lebih dari satu foto kendaraan.",
                ]);
            }

            $this->fotoKendaraanByRow[$row] = $this->storeDrawing($drawing, $row);
        }
    }

    public function afterImport(AfterImport $event): void
    {
        if ($this->storedFotoKendaraan === []) {
            return;
        }

        $unusedPaths = array_values(array_diff(
            $this->storedFotoKendaraan,
            $this->referencedFotoKendaraan
        ));

        if ($unusedPaths !== []) {
            Storage::disk('public')->delete($unusedPaths);
        }
    }

    public function importFailed(ImportFailed $event): void
    {
        if ($this->storedFotoKendaraan !== []) {
            Storage::disk('public')->delete($this->storedFotoKendaraan);
        }
    }

    public function model(array $row)
    {
        $perusahaanId = $row['perusahaan_id'] ?? null;
        $namaPerusahaan = $row['nama_perusahaan'] ?? null;
        $perusahaan = $perusahaanId !== null
            ? Perusahaan::find($perusahaanId)
            : ($namaPerusahaan !== null ? $this->findPerusahaanByName($namaPerusahaan) : null);

        $existingVehicle = Kendaraan::where('plat_nomor', $row['plat_nomor'])->first();
        $existingVehicleId = $existingVehicle?->id;

        if (($row['no_rangka'] ?? null) !== null) {
            $conflict = Kendaraan::where('no_rangka', $row['no_rangka'])
                ->when($existingVehicleId !== null, function ($query) use ($existingVehicleId) {
                    $query->where('id', '!=', $existingVehicleId);
                })
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'no_rangka' => 'Nomor rangka sudah digunakan oleh kendaraan lain.',
                ]);
            }
        }

        if (($row['no_mesin'] ?? null) !== null) {
            $conflict = Kendaraan::where('no_mesin', $row['no_mesin'])
                ->when($existingVehicleId !== null, function ($query) use ($existingVehicleId) {
                    $query->where('id', '!=', $existingVehicleId);
                })
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'no_mesin' => 'Nomor mesin sudah digunakan oleh kendaraan lain.',
                ]);
            }
        }


        if (($perusahaanId !== null || $namaPerusahaan !== null) && $perusahaan === null) {
            throw ValidationException::withMessages([
                'nama_perusahaan' => 'Nama perusahaan tidak ditemukan. Gunakan nama perusahaan yang terdaftar.',
            ]);
        }

        if (
            $perusahaan !== null
            && $namaPerusahaan !== null
            && $this->normalizeCompanyName($row['nama_perusahaan'])
                !== $this->normalizeCompanyName($perusahaan->nama_perusahaan)
        ) {
            throw ValidationException::withMessages([
                'nama_perusahaan' => 'Nama perusahaan tidak sesuai dengan perusahaan_id pada file Excel.',
            ]);
        }

        $rowNumber = $this->getRowNumber();
        $fotoKendaraan = $this->fotoKendaraanByRow[$rowNumber] ?? null;
        if ($fotoKendaraan !== null) {
            $this->referencedFotoKendaraan[] = $fotoKendaraan;
        } else {
            $fotoKendaraan = $this->resolveFotoPath($row['foto_kendaraan'] ?? null);
        }

        $vehicle = $existingVehicle ?? new Kendaraan();
        $attributes = [
            'foto_kendaraan' => $fotoKendaraan ?? $vehicle->foto_kendaraan,
            'plat_nomor' => $row['plat_nomor'],
            'jenis_kendaraan' => $row['jenis_kendaraan'] ?? null,
            'umur_kendaraan' => $row['umur_kendaraan'] ?? null,
            'trayek' => $row['trayek'] ?? null,
            'tanggal_akhir_kps' => $row['tanggal_akhir_kps'] ?? null,
            'tanggal_akhir_blue' => $row['tanggal_akhir_blue'] ?? null,
            'status_kps' => $row['status_kps'] ?? null,
            'status_blue' => $row['status_blue'] ?? null,
            'service' => $row['service'] ?? null,
            'jarak_tempuh' => $row['jarak_tempuh'] ?? null,
        ];

        if ($perusahaan !== null) {
            $attributes['perusahaan_id'] = $perusahaan->id;
            $attributes['nama_perusahaan'] = $perusahaan->nama_perusahaan;
            $attributes['alamat_perusahaan'] = $perusahaan->alamat_perusahaan;
            $attributes['status_smkpau_perusahaan'] = $perusahaan->status_smkpau_perusahaan;
        }

        foreach (['domisili', 'merek_kendaraan', 'no_rangka', 'no_mesin'] as $field) {
            if (($row[$field] ?? null) !== null) {
                $attributes[$field] = $row[$field];
            }
        }

        $vehicle->fill($attributes);

        return $vehicle;
    }

    private function storeDrawing($drawing, int $row): string
    {
        if ($drawing instanceof Drawing) {
            $sourcePath = $drawing->getPath();
            $contents = $sourcePath !== ''
                ? file_get_contents($sourcePath)
                : false;
        } elseif ($drawing instanceof MemoryDrawing) {
            $resource = $drawing->getImageResource();
            if ($resource === null) {
                $contents = false;
            } else {
                ob_start();
                try {
                    $rendered = call_user_func($drawing->getRenderingFunction(), $resource);
                    $contents = $rendered ? ob_get_contents() : false;
                } finally {
                    ob_end_clean();
                }
            }
        } else {
            $contents = false;
        }

        $image = is_string($contents) ? getimagesizefromstring($contents) : false;
        if ($image === false || strlen($contents) > 5 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'foto_kendaraan' => "Foto kendaraan pada baris {$row} tidak dapat dibaca atau melebihi 5 MB.",
            ]);
        }

        $extension = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ][$image['mime']] ?? null;

        if ($extension === null) {
            throw ValidationException::withMessages([
                'foto_kendaraan' => "Foto kendaraan pada baris {$row} harus berformat JPG, JPEG, atau PNG.",
            ]);
        }

        $path = 'kendaraan/' . Str::uuid() . '.' . $extension;
        if (!Storage::disk('public')->put($path, $contents)) {
            throw new \RuntimeException("Foto kendaraan pada baris {$row} gagal disimpan.");
        }

        $this->storedFotoKendaraan[] = $path;

        return $path;
    }

    public function prepareForValidation(array $row, $index): array
    {
        foreach ($row as $column => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $row[$column] = $value === '' ? null : $value;
            }
        }

        foreach ([
            'tgl_akhir_kps' => 'tanggal_akhir_kps',
            'tgl_akhir_blue' => 'tanggal_akhir_blue',
        ] as $alias => $column) {
            if (!array_key_exists($column, $row) && array_key_exists($alias, $row)) {
                $row[$column] = $row[$alias];
            }
            unset($row[$alias]);
        }

        if (isset($row['nama_perusahaan'])) {
            $row['nama_perusahaan'] = preg_replace('/[\p{Z}\s]+/u', ' ', $row['nama_perusahaan']);
            $row['nama_perusahaan'] = preg_replace('/\s*\.\s*/u', '.', $row['nama_perusahaan']);
        }

        if (isset($row['perusahaan_id']) && is_numeric($row['perusahaan_id'])) {
            $perusahaanId = (float) $row['perusahaan_id'];
            if ($perusahaanId === (float) (int) $perusahaanId) {
                $row['perusahaan_id'] = (int) $perusahaanId;
            }
        }

        unset($row['jenis_layanan'], $row['inspeksi'], $row['inspeksi_label']);

        $row['tanggal_akhir_kps'] = $this->normalizeDate($row['tanggal_akhir_kps'] ?? null);
        $row['tanggal_akhir_blue'] = $this->normalizeDate($row['tanggal_akhir_blue'] ?? null);
        $row['jenis_kendaraan'] = $this->normalizeOption($row['jenis_kendaraan'] ?? null, [
            '2.5' => ['tidak ada', 'lainnya'],
            '0.5' => ['minibus/truk 1.1', 'minibus', 'mini bus', 'truk 1.1', '0'],
            '1' => ['medium bus/truk 1.2', 'medium bus', 'truk 1.2'],
            '1.5' => ['big bus/truk 11.2/truk 1.22', 'big bus', 'truk 11.2', 'truk 1.22', '2'],
        ]);
        $row['umur_kendaraan'] = $this->normalizeOption($row['umur_kendaraan'] ?? null, [
            '3.5' => ['tidak ada', 'lainnya'],
            '0' => ['<5 tahun', 'kurang dari 5 tahun'],
            '1.5' => ['5 s.d <10 tahun', '5 sampai <10 tahun'],
            '2.5' => ['10 s.d <15 tahun', '10 sampai <15 tahun'],
        ]);
        $row['trayek'] = $this->normalizeOption($row['trayek'] ?? null, [
            '1' => ['akdp', 'akadp', 'dalam provinsi', 'dalam_provinsi'],
            '2.5' => ['akap', 'luar provinsi', 'luar_provinsi'],
            '4' => ['tidak ada', 'lainnya'],
        ]);
        $row['service'] = $this->normalizeOption($row['service'] ?? null, [
            '4' => ['tidak pernah', 'lainnya'],
            '3.5' => ['1x'],
            '3' => ['3x'],
            '2' => ['6x'],
            '1' => ['9x'],
            '0' => ['12x'],
        ]);
        $row['jarak_tempuh'] = $this->normalizeOption($row['jarak_tempuh'] ?? null, [
            '1' => ['< 5.475 km'],
            '1.5' => ['< 10.950 km'],
            '2' => ['< 21.900 km'],
            '2.5' => ['< 48.800 km', '< 43.800 km'],
            '3' => ['< 87.600 km'],
            '3.5' => ['< 131.400 km'],
            '4' => ['tidak ada', 'lainnya', '> 131.400 km'],
        ]);
        $row['status_kps'] = $this->normalizeStatusPerizinan($row['status_kps'] ?? null);
        $row['status_blue'] = $this->normalizeStatusPerizinan($row['status_blue'] ?? null);

        foreach ([
            'jenis_kendaraan' => '2.5',
            'umur_kendaraan' => '3.5',
            'trayek' => '4',
            'status_kps' => 'Tidak Ada',
            'status_blue' => 'Tidak Ada',
            'service' => '4',
            'jarak_tempuh' => '4',
        ] as $column => $default) {
            $row[$column] = $row[$column] ?? $default;
        }

        return $row;
    }

    public function rules(): array
    {
        return [
            'perusahaan_id' => ['nullable', 'integer', Rule::exists('perusahaans', 'id')],
            'nama_perusahaan' => [
                'required',
                'string',
                'max:100',
                function ($attribute, $value, $fail) {
                    if (
                        $value !== null
                        && (!is_string($value) || $this->findPerusahaanByName($value) === null)
                    ) {
                        $fail('Nama perusahaan tidak ditemukan. Gunakan nama perusahaan yang terdaftar.');
                    }
                },
            ],
            'foto_kendaraan' => ['nullable', 'string', 'max:255'],
            'plat_nomor' => ['required', 'string', 'max:20', 'distinct'],
            'domisili' => ['nullable', 'string', 'max:20'],
            'merek_kendaraan' => ['nullable', 'string', 'max:25'],
            'no_rangka' => ['nullable', 'string', 'max:25', 'distinct'],
            'no_mesin' => ['nullable', 'string', 'max:25', 'distinct'],
            'jenis_kendaraan' => ['nullable', 'in:0.5,1,1.5,2.5'],
            'umur_kendaraan' => ['nullable', 'in:0,1.5,2.5,3.5'],
            'trayek' => ['nullable', 'in:1,2.5,4'],
            'tanggal_akhir_kps' => ['required_unless:status_kps,Tidak Ada', 'nullable', 'date_format:Y-m-d'],
            'tanggal_akhir_blue' => ['required_unless:status_blue,Tidak Ada', 'nullable', 'date_format:Y-m-d'],
            'status_kps' => ['nullable', Rule::in([
                'Tidak Ada',
                '>30 hari keterlambatan',
                '>15 hari keterlambatan',
                '0 hari keterlambatan',
            ])],
            'status_blue' => ['nullable', Rule::in([
                'Tidak Ada',
                '>30 hari keterlambatan',
                '>15 hari keterlambatan',
                '0 hari keterlambatan',
            ])],
            'service' => ['nullable', 'in:0,1,2,3,3.5,4'],
            'jarak_tempuh' => ['nullable', 'in:1,1.5,2,2.5,3,3.5,4'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'perusahaan_id.exists' => 'ID perusahaan tidak ditemukan.',
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.distinct' => 'Plat nomor tidak boleh duplikat dalam file.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'no_rangka.distinct' => 'Nomor rangka tidak boleh duplikat dalam file.',
            'no_rangka.unique' => 'Nomor rangka sudah terdaftar.',
            'no_mesin.distinct' => 'Nomor mesin tidak boleh duplikat dalam file.',
            'no_mesin.unique' => 'Nomor mesin sudah terdaftar.',
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'status_kps.in' => 'Status KPS harus sesuai dengan pilihan yang tersedia.',
            'status_blue.in' => 'Status Blu-E harus sesuai dengan pilihan yang tersedia.',
            'jenis_kendaraan.in' => 'Jenis kendaraan harus sesuai dengan pilihan yang tersedia.',
            'umur_kendaraan.in' => 'Umur kendaraan harus sesuai dengan pilihan yang tersedia.',
            'trayek.in' => 'Trayek harus Tidak Ada (4), AKDP (1), AKAP (2,5), atau Lainnya (4).',
            'tanggal_akhir_kps.required_unless' => 'Tanggal akhir KPS wajib diisi jika Status KPS bukan Tidak Ada.',
            'tanggal_akhir_blue.required_unless' => 'Tanggal akhir Blu-E wajib diisi jika Status Blu-E bukan Tidak Ada.',
            'tanggal_akhir_kps.date_format' => 'Tanggal akhir KPS harus berformat DD-MM-YYYY atau berupa tanggal Excel yang valid.',
            'tanggal_akhir_blue.date_format' => 'Tanggal akhir Blu-E harus berformat DD-MM-YYYY atau berupa tanggal Excel yang valid.',
            'service.in' => 'Service harus Tidak Pernah (4), 1x (3,5), 3x (3), 6x (2), 9x (1), 12x (0), atau Lainnya (4).',
            'jarak_tempuh.in' => 'Jarak tempuh harus sesuai pilihan pada form dengan nilai 1 sampai 4.',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            'perusahaan_id' => 'ID perusahaan',
            'nama_perusahaan' => 'nama perusahaan',
            'foto_kendaraan' => 'foto kendaraan',
            'plat_nomor' => 'plat nomor',
            'domisili' => 'domisili',
            'merek_kendaraan' => 'merek kendaraan',
            'no_rangka' => 'nomor rangka',
            'no_mesin' => 'nomor mesin',
            'jenis_kendaraan' => 'jenis kendaraan',
            'umur_kendaraan' => 'umur kendaraan',
            'trayek' => 'trayek',
            'tanggal_akhir_kps' => 'tanggal akhir KPS',
            'tanggal_akhir_blue' => 'tanggal akhir Blu-E',
            'status_kps' => 'status KPS',
            'status_blue' => 'status Blu-E',
            'service' => 'service',
            'jarak_tempuh' => 'jarak tempuh',
        ];
    }

    private function normalizeOption($value, array $labels): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = strtolower(trim((string) $value));
        if (preg_match('/^\d+,\d+$/', $normalized) === 1) {
            $normalized = str_replace(',', '.', $normalized);
        }

        if (is_numeric($normalized)) {
            $numericValue = (float) $normalized;
            if ($numericValue === (float) (int) $numericValue) {
                return (string) (int) $numericValue;
            }

            foreach (array_keys($labels) as $code) {
                if (is_numeric($code) && (float) $code === $numericValue) {
                    return (string) $code;
                }
            }
        }

        $normalized = preg_replace('/\s+/', ' ', $normalized);
        $compactValue = str_replace(' ', '', $normalized);
        foreach ($labels as $code => $aliases) {
            $compactAliases = array_map(function ($alias) {
                return str_replace(' ', '', $alias);
            }, $aliases);

            if (
                $normalized === (string) $code
                || in_array($normalized, $aliases, true)
                || in_array($compactValue, $compactAliases, true)
            ) {
                return (string) $code;
            }
        }

        return trim((string) $value);
    }

    private function normalizeStatusPerizinan($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = strtolower(preg_replace('/\s+/', ' ', trim((string) $value)));

        return [
            'tidak ada' => 'Tidak Ada',
            '>30 hari keterlambatan' => '>30 hari keterlambatan',
            '>15 hari keterlambatan' => '>15 hari keterlambatan',
            '0 hari keterlambatan' => '0 hari keterlambatan',
            'terdaftar' => '0 hari keterlambatan',
            'tidak terdaftar' => 'Tidak Ada',
            '0' => '0 hari keterlambatan',
            '0.0' => '0 hari keterlambatan',
            '5' => '>15 hari keterlambatan',
            '5.0' => '>15 hari keterlambatan',
            '10' => 'Tidak Ada',
            '10.0' => 'Tidak Ada',
        ][$normalized] ?? trim((string) $value);
    }

    private function normalizeDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_numeric($value) && (float) $value >= 1 && (float) $value <= 2958465) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        if (is_string($value)) {
            $value = trim($value);
            $date = DateTimeImmutable::createFromFormat('!d-m-Y', $value);
            $errors = DateTimeImmutable::getLastErrors();

            if (
                $date !== false
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            ) {
                return $date->format('Y-m-d');
            }

            return $value;
        }

        return (string) $value;
    }

    private function findPerusahaanByName(string $name): ?Perusahaan
    {
        $normalizedName = $this->normalizeCompanyName($name);

        if (!$this->perusahaanLookupLoaded) {
            foreach (Perusahaan::query()->get([
                'id',
                'nama_perusahaan',
                'alamat_perusahaan',
                'status_smkpau_perusahaan',
            ]) as $perusahaan) {
                $key = $this->normalizeCompanyName($perusahaan->nama_perusahaan);

                if (array_key_exists($key, $this->perusahaanByNormalizedName)) {
                    $this->perusahaanByNormalizedName[$key] = null;
                    continue;
                }

                $this->perusahaanByNormalizedName[$key] = $perusahaan;
            }

            $this->perusahaanLookupLoaded = true;
        }

        $perusahaan = $this->perusahaanByNormalizedName[$normalizedName] ?? null;

        return $perusahaan instanceof Perusahaan ? $perusahaan : null;
    }

    private function normalizeCompanyName(string $name): string
    {
        $normalized = preg_replace('/[\p{Z}\s]+/u', ' ', trim($name));
        $normalized = preg_replace('/\s*\.\s*/u', '.', $normalized ?? trim($name));

        return Str::lower($normalized ?? trim($name));
    }

    private function resolveFotoPath($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $path = trim((string) $value);
        $absolutePath = $this->resolveAbsolutePublicDiskPath($path);
        if ($absolutePath !== null) {
            $path = $absolutePath;
        } else {
            $path = ltrim($path, '/');
        }

        foreach (['public/', 'storage/'] as $prefix) {
            if (strpos($path, $prefix) === 0) {
                $path = substr($path, strlen($prefix));
            }
        }

        $candidates = [$path];
        if (strpos($path, '/') === false) {
            $candidates[] = 'kendaraan/' . $path;
        }

        foreach ($candidates as $candidate) {
            if (
                strpos($candidate, 'kendaraan/') === 0
                && strpos($candidate, '..') === false
                && strpos($candidate, '\\') === false
                && strpos($candidate, ':') === false
                && Storage::disk('public')->exists($candidate)
            ) {
                return $candidate;
            }
        }

        throw ValidationException::withMessages([
            'foto_kendaraan' => 'Foto kendaraan tidak ditemukan. Tempelkan foto pada baris yang sama di Excel atau gunakan path kendaraan/... yang sudah tersimpan di storage/app/public.',
        ]);
    }

    private function resolveAbsolutePublicDiskPath(string $path): ?string
    {
        if (preg_match('/^[A-Za-z]:[\\\\\/]/', $path) !== 1) {
            return null;
        }

        $absolutePath = realpath($path);
        $publicDiskRoot = realpath(Storage::disk('public')->path(''));

        if ($absolutePath === false || $publicDiskRoot === false || !is_file($absolutePath)) {
            return null;
        }

        $root = rtrim(str_replace('\\', '/', $publicDiskRoot), '/') . '/';
        $absolute = str_replace('\\', '/', $absolutePath);
        if (stripos($absolute, $root) !== 0) {
            return null;
        }

        return substr($absolute, strlen($root));
    }
}
