<?php

namespace Tests\Unit;

use App\Imports\KecelakaanImport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPUnit\Framework\TestCase;

class KecelakaanImportTest extends TestCase
{
    public function test_it_normalizes_vehicle_involvement_labels_to_scores(): void
    {
        $import = new KecelakaanImport();

        $expectedScores = [
            'Tidak Ada' => '0.00',
            'Tunggal/ Kelalaian Sendiri' => '0.30',
            'Tunggal/ Kelalaian Kendaraan Lain' => '0.60',
            'Tunggal melibatkan Fasilitas Umum' => '0.90',
            'Melibatkan 1 Kendaraan Lain' => '1.20',
            'Melibatkan 2 Kendaraan Lain' => '1.50',
            'Melibatkan s.d 5 Kendaraan Lain' => '1.80',
            'Melibatkan >6 Kendaraan Lain' => '2.25',
            'Tunggal' => '0.30',
            'Melibatkan >5 Kendaraan Lain' => '2.25',
        ];

        foreach ($expectedScores as $label => $score) {
            $prepared = $import->prepareForValidation([
                'kendaraan_terlibat' => $label,
            ], 2);

            $this->assertSame($score, $prepared['kendaraan_terlibat']);
        }
    }

    public function test_it_accepts_numeric_vehicle_involvement_scores(): void
    {
        foreach ([0, 0.3, 0.6, 0.9, 1.2, 1.5, 1.8, 2.25] as $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'kendaraan_terlibat' => $score,
            ], 2);

            $this->assertSame(number_format((float) $score, 2, '.', ''), $prepared['kendaraan_terlibat']);
        }
    }

    public function test_empty_accident_answers_default_to_the_minimum_scores(): void
    {
        $prepared = (new KecelakaanImport())->prepareForValidation([], 2);

        $this->assertSame('0.00', $prepared['kendaraan_terlibat']);
        $this->assertSame('0', $prepared['status_meninggal_dunia']);
        $this->assertSame('0.0', $prepared['status_luka_berat']);
        $this->assertSame('0.00', $prepared['status_luka_ringan']);
        $this->assertSame('0.00', $prepared['waktu_penyelesaian_kecelakaan']);
        $this->assertSame('Tidak Ada', $prepared['peran_dalam_kejadian']);
        $this->assertSame('Tidak Ada', $prepared['tingkat_kerusakan_kendaraan']);
        $this->assertArrayNotHasKey('korban', $prepared);
        $this->assertArrayNotHasKey('jenis_luka_berat', $prepared);
        $this->assertArrayNotHasKey('jml_luka_berat', $prepared);
        $this->assertArrayNotHasKey('jenis_luka_ringan', $prepared);
        $this->assertArrayNotHasKey('jml_luka_ringan', $prepared);
    }

    public function test_it_normalizes_death_count_labels_to_scores(): void
    {
        $expectedScores = [
            'Tidak Ada' => '0',
            '1 s.d 3 korban' => '1',
            '4 s.d 7 korban' => '2',
            '>7 korban' => '3',
            'lebih dari 7 korban' => '3',
        ];

        foreach ($expectedScores as $label => $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'status_meninggal_dunia' => $label,
            ], 2);

            $this->assertSame($score, $prepared['status_meninggal_dunia']);
        }
    }

    public function test_it_accepts_numeric_death_count_scores(): void
    {
        foreach ([0, 1, 2, 3] as $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'status_meninggal_dunia' => $score,
            ], 2);

            $this->assertSame((string) $score, $prepared['status_meninggal_dunia']);
        }
    }

    public function test_it_normalizes_severe_injury_count_labels_to_scores(): void
    {
        $expectedScores = [
            'Tidak Ada' => '0.0',
            '1 s.d 3 korban' => '0.5',
            '4 s.d 7 korban' => '1.0',
            '>7 korban' => '1.5',
            'lebih dari 7 korban' => '1.5',
        ];

        foreach ($expectedScores as $label => $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'status_luka_berat' => $label,
            ], 2);

            $this->assertSame($score, $prepared['status_luka_berat']);
        }
    }

    public function test_it_accepts_numeric_severe_injury_count_scores(): void
    {
        foreach ([0, 0.5, 1, 1.5] as $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'status_luka_berat' => $score,
            ], 2);

            $this->assertSame(number_format((float) $score, 1, '.', ''), $prepared['status_luka_berat']);
        }
    }

    public function test_it_normalizes_minor_injury_count_labels_to_scores(): void
    {
        $expectedScores = [
            'Tidak Ada' => '0.00',
            '1 s.d 3 korban' => '0.25',
            '4 s.d 7 korban' => '0.50',
            '>7 korban' => '0.75',
            'lebih dari 7 korban' => '0.75',
        ];

        foreach ($expectedScores as $label => $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'status_luka_ringan' => $label,
            ], 2);

            $this->assertSame($score, $prepared['status_luka_ringan']);
        }
    }

    public function test_it_accepts_numeric_minor_injury_count_scores(): void
    {
        foreach ([0, 0.25, 0.5, 0.75] as $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'status_luka_ringan' => $score,
            ], 2);

            $this->assertSame(number_format((float) $score, 2, '.', ''), $prepared['status_luka_ringan']);
        }
    }

    public function test_it_normalizes_vehicle_damage_labels_to_new_categories(): void
    {
        $expectedCategories = [
            'Tidak Ada' => 'Tidak Ada',
            'Body Lecet/ Penyok' => 'Body Lecet/ Penyok',
            'Body Lecet atau Penyok' => 'Body Lecet/ Penyok',
            'Body Retak/ Patah' => 'Body Retak/ Patah',
            'Body Retak atau Patah' => 'Body Retak/ Patah',
            'Chasis Terdorong' => 'Chasis Terdorong',
            'Chasis Retak/Patah' => 'Chasis Retak/ Patah',
            'Kerusakan <30%' => 'Kerusakan <30%',
            'Kerusakan <70%' => 'Kerusakan <70%',
            'Kerusakan Body < 60%' => 'Kerusakan <70%',
            'Rusak Berat' => 'Rusak Berat',
            'Kerusakan Body > 70%' => 'Rusak Berat',
            'Rusak Parah' => 'Rusak Berat',
        ];

        foreach ($expectedCategories as $input => $expected) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'tingkat_kerusakan_kendaraan' => $input,
            ], 2);

            $this->assertSame($expected, $prepared['tingkat_kerusakan_kendaraan']);
        }
    }

    public function test_it_normalizes_accident_resolution_time_labels_to_scores(): void
    {
        $expectedScores = [
            'Tidak Ada' => '0.00',
            'Selesai Ditempat' => '0.30',
            'Selesai di Tempat' => '0.30',
            '<7 Hari' => '0.60',
            '<2 Minggu' => '0.90',
            '<1 Bulan' => '1.20',
            '<3 Bulan' => '1.50',
            '<6 Bulan' => '1.80',
            'Lainnya' => '2.25',
        ];

        foreach ($expectedScores as $label => $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'waktu_penyelesaian_kecelakaan' => $label,
            ], 2);

            $this->assertSame($score, $prepared['waktu_penyelesaian_kecelakaan']);
        }
    }

    public function test_it_accepts_numeric_accident_resolution_time_scores(): void
    {
        foreach ([0, 0.3, 0.6, 0.9, 1.2, 1.5, 1.8, 2.25] as $score) {
            $prepared = (new KecelakaanImport())->prepareForValidation([
                'waktu_penyelesaian_kecelakaan' => $score,
            ], 2);

            $this->assertSame(number_format((float) $score, 2, '.', ''), $prepared['waktu_penyelesaian_kecelakaan']);
        }
    }

    public function test_it_maps_category_heading_aliases_to_import_fields(): void
    {
        $prepared = (new KecelakaanImport())->prepareForValidation([
            'kategori_kendaraan_yang_terlibat' => 'Tunggal',
            'kategori_jumlah_korban' => 'Tidak Ada',
            'jenis_luka_berat' => 'Patah Tulang',
            'jml_luka_berat' => '1 s.d 3',
            'jenis_luka_ringan' => 'Memar',
            'jml_luka_ringan' => '1 s.d 7',
        ], 2);

        $this->assertSame('0.30', $prepared['kendaraan_terlibat']);
        $this->assertArrayNotHasKey('kategori_jumlah_korban', $prepared);
        $this->assertArrayNotHasKey('korban', $prepared);
        $this->assertArrayNotHasKey('jenis_luka_berat', $prepared);
        $this->assertArrayNotHasKey('jml_luka_berat', $prepared);
        $this->assertArrayNotHasKey('jenis_luka_ringan', $prepared);
        $this->assertArrayNotHasKey('jml_luka_ringan', $prepared);
        $this->assertArrayNotHasKey('kategori_kendaraan_yang_terlibat', $prepared);
    }

    public function test_it_maps_the_vehicle_plate_heading_to_the_import_field(): void
    {
        $prepared = (new KecelakaanImport())->prepareForValidation([
            'plat_nomor_kendaraan' => 'B 1234 CD',
        ], 2);

        $this->assertSame('B 1234 CD', $prepared['plat_nomor']);
        $this->assertArrayNotHasKey('plat_nomor_kendaraan', $prepared);
    }

    public function test_it_maps_common_driver_heading_aliases_to_import_fields(): void
    {
        $prepared = (new KecelakaanImport())->prepareForValidation([
            'pengemudi' => 'Budi Santoso',
            'id_pengemudi' => '12',
        ], 2);

        $this->assertSame('Budi Santoso', $prepared['nama_pengemudi']);
        $this->assertSame(12, $prepared['pengemudi_id']);
        $this->assertArrayNotHasKey('pengemudi', $prepared);
        $this->assertArrayNotHasKey('id_pengemudi', $prepared);
    }

    public function test_it_normalizes_excel_datetime_serials_to_the_displayed_minute(): void
    {
        $prepared = (new KecelakaanImport())->prepareForValidation([
            'waktu' => 46358.67015046296,
        ], 2);

        $this->assertSame('2026-12-02 16:05:00', $prepared['waktu']);
    }

    public function test_it_normalizes_template_datetime_and_comma_decimal_scores(): void
    {
        $import = new KecelakaanImport();
        $date = $import->prepareForValidation([
            'waktu' => '02-12-2026 16:05:01',
        ], 2);
        $scores = $import->prepareForValidation([
            'kendaraan_terlibat' => '0,30',
            'status_meninggal_dunia' => '1,0',
            'status_luka_berat' => '0,5',
            'status_luka_ringan' => '0,25',
            'tingkat_kerusakan_kendaraan' => '0,30',
            'waktu_penyelesaian_kecelakaan' => '2,25',
        ], 2);

        $this->assertSame('2026-12-02 16:05:01', $date['waktu']);
        $this->assertSame('0.30', $scores['kendaraan_terlibat']);
        $this->assertSame('1', $scores['status_meninggal_dunia']);
        $this->assertSame('0.5', $scores['status_luka_berat']);
        $this->assertSame('0.25', $scores['status_luka_ringan']);
        $this->assertSame('Body Lecet/ Penyok', $scores['tingkat_kerusakan_kendaraan']);
        $this->assertSame('2.25', $scores['waktu_penyelesaian_kecelakaan']);
    }

    public function test_it_imports_only_the_first_input_sheet(): void
    {
        $import = new KecelakaanImport();

        $this->assertSame([0], array_keys($import->sheets()));
    }

    public function test_template_uses_vehicle_identifiers_and_makes_driver_optional(): void
    {
        $templatePath = dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR . 'public'
            . DIRECTORY_SEPARATOR . '4. Kecelakaan_Template_PlatNomor.xlsx';
        $spreadsheet = IOFactory::load($templatePath);
        $headers = $spreadsheet->getSheet(0)->rangeToArray('A1:L1', null, true, false)[0];
        $instructions = $spreadsheet->getSheetByName('Petunjuk');
        $rules = (new KecelakaanImport())->rules();
        $instructionRows = $instructions->toArray(null, true, true, false);

        $this->assertSame('plat_nomor', $headers[0]);
        $this->assertNotContains('kendaraan_id', $headers);
        $this->assertStringNotContainsString(
            'kendaraan_id',
            $spreadsheet->getSheet(0)->getComment('A1')->getText()->getPlainText()
        );
        $this->assertContains('nama_pengemudi', $headers);
        $this->assertContains('pengemudi_id', $headers);
        $this->assertContains('required', $rules['plat_nomor']);
        $this->assertArrayNotHasKey('kendaraan_id', $rules);
        $this->assertStringNotContainsString('kendaraan_id', json_encode($instructionRows));
        $this->assertContains('nullable', $rules['nama_pengemudi']);
        $this->assertNotContains('required_without:pengemudi_id', $rules['nama_pengemudi']);
        $this->assertStringContainsString(
            'plat nomor kendaraan yang terdaftar',
            $instructions->rangeToArray('A4:B4', null, true, false)[0][1]
        );
        $this->assertStringContainsString(
            'pengemudi terbaru',
            $instructions->rangeToArray('A15:B15', null, true, false)[0][1]
        );
    }
}
