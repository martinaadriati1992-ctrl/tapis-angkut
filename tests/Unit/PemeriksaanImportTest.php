<?php

namespace Tests\Unit;

use App\Imports\PemeriksaanImport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPUnit\Framework\TestCase;

class PemeriksaanImportTest extends TestCase
{
    public function test_it_ignores_removed_correction_and_verification_columns(): void
    {
        $prepared = (new PemeriksaanImport())->prepareForValidation([
            'koreksi' => 'Sudah Terpenuhi',
            'verifikasi' => 'Sudah Sesuai',
            'status_resiko' => 'Sudah Terpenuhi',
        ], 2);

        $this->assertArrayNotHasKey('koreksi', $prepared);
        $this->assertArrayNotHasKey('verifikasi', $prepared);
        $this->assertSame('0', $prepared['status_penutupan']);
    }

    public function test_it_ignores_removed_inspection_relation_columns(): void
    {
        $prepared = (new PemeriksaanImport())->prepareForValidation([
            'inspeksi_id' => 999,
            'temuan_inspeksi' => 'Lampu belakang rusak',
            'sanksi_inspeksi' => 'Peringatan/Tilang',
            'sanksi' => 'Peringatan/Tilang',
        ], 2);

        foreach (['inspeksi_id', 'temuan_inspeksi', 'sanksi_inspeksi', 'sanksi'] as $field) {
            $this->assertArrayNotHasKey($field, $prepared);
        }
    }

    public function test_it_normalizes_closure_labels_to_scores(): void
    {
        $import = new PemeriksaanImport();
        $cases = [
            ['status_penutupan' => 'Sudah Terpenuhi', 'expected' => '0'],
            ['status_penutupan' => 'Sudah Sebagian Terpenuhi', 'expected' => '2.5'],
            ['status_penutupan' => 'Belum Terpenuhi', 'expected' => '5'],
            ['status_penutupan' => '2.5', 'expected' => '2.5'],
        ];

        foreach ($cases as $case) {
            $field = 'status_penutupan';
            $prepared = $import->prepareForValidation([$field => $case[$field]], 2);

            $this->assertSame($case['expected'], $prepared[$field]);
        }
    }

    public function test_an_empty_closure_status_defaults_to_the_highest_score(): void
    {
        $prepared = (new PemeriksaanImport())->prepareForValidation([], 2);

        $this->assertSame('5', $prepared['status_penutupan']);
    }

    public function test_it_maps_legacy_template_headings_to_import_fields(): void
    {
        $prepared = (new PemeriksaanImport())->prepareForValidation([
            'lokasi' => 'Jalan Merdeka',
            'sanksi' => 'Peringatan/Tilang',
            'status_resiko' => 'Sudah Sebagian Terpenuhi',
        ], 2);

        $this->assertSame('Jalan Merdeka', $prepared['lokasi_kecelakaan']);
        $this->assertSame('2.5', $prepared['status_penutupan']);
        $this->assertArrayNotHasKey('lokasi', $prepared);
        $this->assertArrayNotHasKey('sanksi', $prepared);
        $this->assertArrayNotHasKey('sanksi_inspeksi', $prepared);
        $this->assertArrayNotHasKey('status_resiko', $prepared);
    }

    public function test_it_normalizes_excel_datetime_serials_to_the_displayed_minute(): void
    {
        $prepared = (new PemeriksaanImport())->prepareForValidation([
            'waktu_kecelakaan' => 46358.666678241,
        ], 2);

        $this->assertSame('2026-12-02 16:00:00', $prepared['waktu_kecelakaan']);
    }

    public function test_it_normalizes_template_datetime_and_comma_decimal_closure_score(): void
    {
        $prepared = (new PemeriksaanImport())->prepareForValidation([
            'waktu_kecelakaan' => '02-12-2026 16:00:01',
            'status_penutupan' => '2,5',
        ], 2);

        $this->assertSame('2026-12-02 16:00:01', $prepared['waktu_kecelakaan']);
        $this->assertSame('2.5', $prepared['status_penutupan']);
    }

    public function test_it_imports_only_the_first_input_sheet(): void
    {
        $import = new PemeriksaanImport();

        $this->assertSame([0], array_keys($import->sheets()));
    }

    public function test_template_requires_only_the_vehicle_plate_for_vehicle_resolution(): void
    {
        $templatePath = dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR . 'public'
            . DIRECTORY_SEPARATOR . '6. Pemeriksaan_Template_PlatNomor.xlsx';
        $spreadsheet = IOFactory::load($templatePath);
        $headers = $spreadsheet->getSheet(0)->rangeToArray('A1:B1', null, true, false)[0];
        $rules = (new PemeriksaanImport())->rules();

        $this->assertSame(['plat_nomor', 'status_penutupan'], $headers);
        $this->assertArrayNotHasKey('kendaraan_id', $rules);
        $this->assertContains('required', $rules['plat_nomor']);
        $this->assertNotContains('required_without:pengemudi_id', $rules['nama_pengemudi']);
        $this->assertStringContainsString(
            'pengemudi terbaru',
            $spreadsheet->getSheetByName('Petunjuk')->getCell('B3')->getValue()
        );
    }
}
