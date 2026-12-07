<?php

namespace Tests\Unit;

use App\Imports\PerusahaanImport;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use PHPUnit\Framework\TestCase;

class PerusahaanImportTest extends TestCase
{
    public function test_it_accepts_a_blank_operating_license_number(): void
    {
        $prepared = (new PerusahaanImport())->prepareForValidation([
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            '   ',
            'Terdaftar',
        ], 2);

        $this->assertNull($prepared[6]);
    }

    public function test_only_company_name_and_status_are_required_for_import(): void
    {
        $rules = (new PerusahaanImport())->rules();

        $this->assertStringContainsString('required', $rules['1']);
        $this->assertStringContainsString('required', $rules['7']);
        foreach ([2, 3, 4, 5, 6] as $field) {
            $this->assertStringContainsString('nullable', $rules[(string) $field]);
            $this->assertStringNotContainsString('required', $rules[(string) $field]);
        }
    }

    public function test_it_maps_rows_without_a_leading_number_column(): void
    {
        $row = [
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            'IZIN-001',
            ' tidak   TERDAFTAR ',
        ];

        $prepared = (new PerusahaanImport())->prepareForValidation($row, 2);

        $this->assertSame([
            1 => 'PT Contoh',
            2 => 'Jalan Merdeka',
            3 => 'Budi',
            4 => '08123456789',
            5 => 'contoh@example.com',
            6 => 'IZIN-001',
            7 => '4',
        ], $prepared);
    }

    public function test_it_skips_a_leading_number_column(): void
    {
        $row = [
            1,
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            'IZIN-001',
            'Terdaftar',
        ];

        $prepared = (new PerusahaanImport())->prepareForValidation($row, 2);

        $this->assertSame([
            1 => 'PT Contoh',
            2 => 'Jalan Merdeka',
            3 => 'Budi',
            4 => '08123456789',
            5 => 'contoh@example.com',
            6 => 'IZIN-001',
            7 => '0',
        ], $prepared);
    }

    public function test_it_keeps_company_fields_when_the_row_has_styled_extra_columns(): void
    {
        $prepared = (new PerusahaanImport())->prepareForValidation([
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            null,
            'Terdaftar',
            null,
        ], 2);

        $this->assertSame('PT Contoh', $prepared[1]);
        $this->assertSame('contoh@example.com', $prepared[5]);
        $this->assertNull($prepared[6]);
        $this->assertSame('0', $prepared[7]);
    }

    public function test_it_imports_only_company_input_sheets_and_limits_columns(): void
    {
        $import = new PerusahaanImport();

        $this->assertSame([0], array_keys($import->sheets()));
        $this->assertSame('H', $import->endColumn());
        $this->assertInstanceOf(WithChunkReading::class, $import);
        $this->assertSame(100, $import->chunkSize());
    }

    public function test_it_accepts_numeric_status_values(): void
    {
        $import = new PerusahaanImport();

        $belumMengajukan = $import->prepareForValidation([
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            'IZIN-001',
            'Belum Mengajukan',
        ], 2);

        $perbaikan = $import->prepareForValidation([
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            'IZIN-001',
            '2',
        ], 2);

        $this->assertSame('4', $belumMengajukan[7]);
        $this->assertSame('2', $perbaikan[7]);

        $lulus = $import->prepareForValidation([
            'PT Contoh',
            'Jalan Merdeka',
            'Budi',
            '08123456789',
            'contoh@example.com',
            'IZIN-001',
            '0',
        ], 2);

        $this->assertSame('0', $lulus[7]);
    }

    public function test_a_blank_status_defaults_to_the_highest_score(): void
    {
        $prepared = (new PerusahaanImport())->prepareForValidation([
            'PT Contoh',
            null,
            null,
            null,
            null,
            null,
            null,
        ], 2);

        $this->assertSame('4', $prepared[7]);
    }
}
