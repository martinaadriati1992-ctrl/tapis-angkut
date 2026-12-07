<?php

namespace App\Imports;

use App\Models\Perusahaan;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithColumnLimit;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\BeforeSheet;

class PerusahaanImport implements ToModel, WithStartRow, WithValidation, SkipsEmptyRows, WithMultipleSheets, WithColumnLimit, WithChunkReading, WithEvents
{
    private ?bool $hasLeadingNumberColumn = null;

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function endColumn(): string
    {
        return 'H';
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => [$this, 'beforeSheet'],
        ];
    }

    public function beforeSheet(BeforeSheet $event): void
    {
        $firstHeader = strtolower(trim((string) $event->sheet->getDelegate()->getCell('A1')->getValue()));
        $this->hasLeadingNumberColumn = in_array($firstHeader, ['no', 'no.', 'nomor', '#'], true);
    }

    public function model(array $row)
    {
        return new Perusahaan([
            'nama_perusahaan' => $row[1],
            'alamat_perusahaan' => $row[2],
            'nama_pemilik_perusahaan' => $row[3],
            'nohp_perusahaan' => $row[4],
            'email_perusahaan' => $row[5],
            'no_izin_penyelenggara' => isset($row[6]) && trim((string) $row[6]) !== ''
                ? trim((string) $row[6])
                : null,
            'status_smkpau_perusahaan' => $row[7],
        ]);
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2; // Mulai membaca dari baris ke-2 (mengabaikan header)
    }

    public function prepareForValidation(array $row, $index): array
    {
        $values = array_values($row);
        $hasLeadingNumberColumn = $this->hasLeadingNumberColumn
            ?? (count($values) > 7 && is_numeric($values[0] ?? null));
        $offset = $hasLeadingNumberColumn ? 1 : 0;
        $prepared = [];

        foreach (range(1, 7) as $column) {
            $value = $values[$column - 1 + $offset] ?? null;
            $prepared[$column] = $value === null ? null : (trim((string) $value) === '' ? null : trim((string) $value));
        }

        if (isset($prepared[7])) {
            $status = strtolower(preg_replace('/\s+/', ' ', $prepared[7]));
            $prepared[7] = [
                'lulus' => '0',
                'perbaikan' => '2',
                'belum mengajukan' => '4',
                'terdaftar' => '0',
                'tidak terdaftar' => '4',
                '10' => '4',
                '0' => '0',
                '2' => '2',
                '4' => '4',
            ][$status] ?? $prepared[7];
        }
        $prepared[7] = $prepared[7] ?? '4';

        return $prepared;
    }

    public function rules(): array
    {
        return [
            '1' => 'required|string|max:100|distinct|unique:perusahaans,nama_perusahaan',
            '2' => 'nullable|string|max:255',
            '3' => 'nullable|string|max:100',
            '4' => 'nullable|string|max:20',
            '5' => 'nullable|email|max:50',
            '6' => 'nullable|string|max:20',
            '7' => 'required|in:0,2,4',
        ];
    }

    /**
     * @return array
    */
    public function customValidationMessages(): array
    {
        return [
            '1.required' => 'Nama perusahaan wajib diisi.',
            '1.distinct' => 'Nama perusahaan tidak boleh duplikat dalam file.',
            '1.unique' => 'Nama perusahaan sudah terdaftar.',
            '5.email' => 'Format email perusahaan tidak valid.',
            '7.required' => 'Status SMKPAU wajib diisi.',
            '7.in' => 'Status SMKPAU harus Lulus, Perbaikan, atau Belum Mengajukan.',
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            '1' => 'nama perusahaan',
            '2' => 'alamat perusahaan',
            '3' => 'nama pemilik perusahaan',
            '4' => 'nomor telepon perusahaan',
            '5' => 'email perusahaan',
            '6' => 'no izin penyelenggara',
            '7' => 'status SMKPAU',
        ];
    }
}
