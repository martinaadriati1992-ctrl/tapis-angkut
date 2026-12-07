<?php

namespace Tests\Unit;

use App\Imports\KendaraanImport;
use App\Models\Inspeksi;
use App\Models\Kendaraan;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class KendaraanImportTest extends TestCase
{
    public function test_vehicle_template_has_import_sheet_and_matching_headers(): void
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(
            dirname(__DIR__, 2) . '/public/2. Kendaraan_Template.xlsx'
        );
        $worksheet = $spreadsheet->getSheetByName('Input Kendaraan');

        $this->assertNotNull($worksheet);
        $this->assertSame([
            'nama_perusahaan',
            'foto_kendaraan',
            'plat_nomor',
            'domisili',
            'merek_kendaraan',
            'no_rangka',
            'no_mesin',
            'jenis_kendaraan',
            'umur_kendaraan',
            'trayek',
            'tanggal_akhir_kps',
            'status_kps',
            'tanggal_akhir_blue',
            'status_blue',
            'service',
            'jarak_tempuh',
        ], $worksheet->rangeToArray('A1:P1')[0]);
    }

    public function test_it_imports_the_first_sheet_regardless_of_its_name(): void
    {
        $import = new KendaraanImport();

        $this->assertSame([0], array_keys($import->sheets()));
    }

    public function test_only_license_plate_and_company_name_are_required_for_import(): void
    {
        $rules = (new KendaraanImport())->rules();

        $this->assertContains('required', $rules['plat_nomor']);
        $this->assertContains('required', $rules['nama_perusahaan']);

        foreach ($rules as $field => $fieldRules) {
            if (in_array($field, ['plat_nomor', 'nama_perusahaan'], true)) {
                continue;
            }

            $stringRules = array_values(array_filter($fieldRules, 'is_string'));
            $this->assertContains('nullable', $stringRules, $field);
            $this->assertNotContains('required', $stringRules, $field);
        }

        $this->assertContains('required_unless:status_kps,Tidak Ada', $rules['tanggal_akhir_kps']);
        $this->assertContains('required_unless:status_blue,Tidak Ada', $rules['tanggal_akhir_blue']);
    }

    public function test_import_allows_existing_vehicle_identifiers_for_updates(): void
    {
        $rules = (new KendaraanImport())->rules();

        $this->assertNotContains('unique:kendaraans,plat_nomor', $rules['plat_nomor']);
        $this->assertNotContains('unique:kendaraans,no_rangka', $rules['no_rangka']);
        $this->assertNotContains('unique:kendaraans,no_mesin', $rules['no_mesin']);
    }

    public function test_it_normalizes_excel_options_and_status_labels(): void
    {
        $dateSerial = \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(new \DateTimeImmutable('2026-12-05'));
        $prepared = (new KendaraanImport())->prepareForValidation([
            'perusahaan_id' => '12',
            'jenis_kendaraan' => 'Medium Bus',
            'trayek' => 'AKAP',
            'status_kps' => 'Terdaftar',
            'status_blue' => 'Tidak Terdaftar',
            'service' => '3x',
            'jarak_tempuh' => '<10.950 km',
            'tanggal_akhir_kps' => $dateSerial,
            'tanggal_akhir_blue' => $dateSerial,
        ], 2);

        $this->assertSame(12, $prepared['perusahaan_id']);
        $this->assertSame('1', $prepared['jenis_kendaraan']);
        $this->assertSame('2.5', $prepared['trayek']);
        $this->assertSame('0 hari keterlambatan', $prepared['status_kps']);
        $this->assertSame('Tidak Ada', $prepared['status_blue']);
        $this->assertSame('3', $prepared['service']);
        $this->assertSame('1.5', $prepared['jarak_tempuh']);
        $this->assertSame('2026-12-05', $prepared['tanggal_akhir_kps']);
        $this->assertSame('2026-12-05', $prepared['tanggal_akhir_blue']);
        $this->assertArrayNotHasKey('inspeksi_label', $prepared);
    }

    public function test_it_normalizes_day_month_year_dates_and_short_date_headers(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'tgl_akhir_kps' => '31-12-2026',
            'tgl_akhir_blue' => '05-01-2027',
        ], 2);

        $this->assertSame('2026-12-31', $prepared['tanggal_akhir_kps']);
        $this->assertSame('2027-01-05', $prepared['tanggal_akhir_blue']);
        $this->assertArrayNotHasKey('tgl_akhir_kps', $prepared);
        $this->assertArrayNotHasKey('tgl_akhir_blue', $prepared);
    }

    public function test_empty_scored_fields_default_to_the_highest_values(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([], 2);

        $this->assertSame('2.5', $prepared['jenis_kendaraan']);
        $this->assertSame('3.5', $prepared['umur_kendaraan']);
        $this->assertSame('4', $prepared['trayek']);
        $this->assertSame('Tidak Ada', $prepared['status_kps']);
        $this->assertSame('Tidak Ada', $prepared['status_blue']);
        $this->assertSame('4', $prepared['service']);
        $this->assertSame('4', $prepared['jarak_tempuh']);
    }

    public function test_it_calculates_remaining_kps_validity_in_days(): void
    {
        Carbon::setTestNow('2026-12-05 20:00:00');

        try {
            $future = new Kendaraan(['tanggal_akhir_kps' => '2026-12-10']);
            $expiresToday = new Kendaraan(['tanggal_akhir_kps' => '2026-12-05']);
            $expired = new Kendaraan(['tanggal_akhir_kps' => '2026-12-03']);
            $withoutDate = new Kendaraan();
            $futureBlue = new Kendaraan(['tanggal_akhir_blue' => '2026-12-10']);
            $expiredBlue = new Kendaraan(['tanggal_akhir_blue' => '2026-12-03']);
            $withoutBlueDate = new Kendaraan();

            $this->assertSame(5, $future->sisa_masa_berlaku_kps);
            $this->assertSame('5 hari', $future->sisa_masa_berlaku_kps_label);
            $this->assertSame(0, $expiresToday->sisa_masa_berlaku_kps);
            $this->assertSame(-2, $expired->sisa_masa_berlaku_kps);
            $this->assertSame('-2 hari', $expired->sisa_masa_berlaku_kps_label);
            $this->assertNull($withoutDate->sisa_masa_berlaku_kps);
            $this->assertSame('-', $withoutDate->sisa_masa_berlaku_kps_label);
            $this->assertSame(5, $futureBlue->sisa_masa_berlaku_blue);
            $this->assertSame('5 hari', $futureBlue->sisa_masa_berlaku_blue_label);
            $this->assertSame(-2, $expiredBlue->sisa_masa_berlaku_blue);
            $this->assertSame('-2 hari', $expiredBlue->sisa_masa_berlaku_blue_label);
            $this->assertNull($withoutBlueDate->sisa_masa_berlaku_blue);
            $this->assertSame('-', $withoutBlueDate->sisa_masa_berlaku_blue_label);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_it_ignores_legacy_jenis_layanan_column(): void
    {
        $import = new KendaraanImport();
        $prepared = $import->prepareForValidation(['jenis_layanan' => 'AKAP'], 2);

        $this->assertArrayNotHasKey('jenis_layanan', $prepared);
        $this->assertArrayNotHasKey('jenis_layanan', $import->rules());
    }

    public function test_it_normalizes_vehicle_type_labels_and_scores(): void
    {
        $cases = [
            'Tidak Ada' => '2.5',
            'Minibus/Truk 1.1' => '0.5',
            'Medium Bus/Truk 1.2' => '1',
            'Big Bus/Truk 11.2/Truk 1.22' => '1.5',
            'Lainnya' => '2.5',
            'Mini Bus' => '0.5',
            'Medium Bus' => '1',
            'Big Bus' => '1.5',
        ];

        foreach ($cases as $label => $score) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'jenis_kendaraan' => $label,
            ], 2);

            $this->assertSame($score, $prepared['jenis_kendaraan']);
        }
    }

    public function test_it_normalizes_vehicle_age_labels_and_scores(): void
    {
        $cases = [
            'Tidak Ada' => '3.5',
            '<5 Tahun' => '0',
            '5 s.d <10 Tahun' => '1.5',
            '10 s.d <15 Tahun' => '2.5',
            'Lainnya' => '3.5',
        ];

        foreach ($cases as $label => $score) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'umur_kendaraan' => $label,
            ], 2);

            $this->assertSame($score, $prepared['umur_kendaraan']);
        }
    }

    public function test_it_normalizes_trayek_labels_and_scores(): void
    {
        $cases = [
            'Tidak Ada' => '4',
            'AKDP' => '1',
            'AKAP' => '2.5',
            'Lainnya' => '4',
            'Dalam Provinsi' => '1',
            'Luar Provinsi' => '2.5',
        ];

        foreach ($cases as $label => $score) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'trayek' => $label,
            ], 2);

            $this->assertSame($score, $prepared['trayek']);
        }
    }

    public function test_it_normalizes_service_labels_and_scores(): void
    {
        $cases = [
            'Tidak Pernah' => '4',
            '1x' => '3.5',
            '3,5' => '3.5',
            '3x' => '3',
            '6x' => '2',
            '9x' => '1',
            '12x' => '0',
            'Lainnya' => '4',
            '3.5' => '3.5',
            '3.50' => '3.5',
            '3,50' => '3.5',
        ];

        foreach ($cases as $label => $score) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'service' => $label,
            ], 2);

            $this->assertSame($score, $prepared['service']);
        }
    }

    public function test_it_normalizes_annual_distance_labels_and_scores(): void
    {
        $cases = [
            '<5.475 km' => '1',
            '<10.950 km' => '1.5',
            '<21.900 km' => '2',
            '<48.800 km' => '2.5',
            '<87.600 km' => '3',
            '<131.400 km' => '3.5',
            'Lainnya' => '4',
            'Tidak Ada' => '4',
        ];

        foreach ($cases as $label => $score) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'jarak_tempuh' => $label,
            ], 2);

            $this->assertSame($score, $prepared['jarak_tempuh']);
        }
    }

    public function test_it_converts_blank_cells_to_null(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'perusahaan_id' => '',
            'nama_perusahaan' => ' PT Contoh ',
            'foto_kendaraan' => ' ',
        ], 2);

        $this->assertNull($prepared['perusahaan_id']);
        $this->assertSame('PT Contoh', $prepared['nama_perusahaan']);
        $this->assertNull($prepared['foto_kendaraan']);
    }

    public function test_it_normalizes_company_names_with_extra_whitespace(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'nama_perusahaan' => "  PT\tContoh   Jaya  ",
        ], 2);

        $this->assertSame('PT Contoh Jaya', $prepared['nama_perusahaan']);
    }

    public function test_it_normalizes_company_name_spacing_around_periods(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'nama_perusahaan' => 'PO. PUSPA JAYA',
        ], 2);

        $this->assertSame('PO.PUSPA JAYA', $prepared['nama_perusahaan']);
    }

    public function test_it_normalizes_numeric_status_values(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'status_kps' => 0,
            'status_blue' => '0',
        ], 2);

        $this->assertSame('0 hari keterlambatan', $prepared['status_kps']);
        $this->assertSame('0 hari keterlambatan', $prepared['status_blue']);
    }

    public function test_it_normalizes_status_kps_choices_and_legacy_values(): void
    {
        $cases = [
            'Tidak Ada' => 'Tidak Ada',
            '>30 hari keterlambatan' => '>30 hari keterlambatan',
            '>15 hari keterlambatan' => '>15 hari keterlambatan',
            '0 hari keterlambatan' => '0 hari keterlambatan',
            'Terdaftar' => '0 hari keterlambatan',
            'Tidak Terdaftar' => 'Tidak Ada',
            '10' => 'Tidak Ada',
            '5' => '>15 hari keterlambatan',
            '0' => '0 hari keterlambatan',
        ];

        foreach ($cases as $input => $expected) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'status_kps' => $input,
            ], 2);

            $this->assertSame($expected, $prepared['status_kps']);
        }
    }

    public function test_status_kps_choices_preserve_the_label_and_score(): void
    {
        $choices = [
            'Tidak Ada' => 10,
            '>30 hari keterlambatan' => 10,
            '>15 hari keterlambatan' => 5,
            '0 hari keterlambatan' => 0,
        ];

        foreach ($choices as $label => $score) {
            $kendaraan = new Kendaraan(['status_kps' => $label]);

            $this->assertSame($score, (int) $kendaraan->status_kps);
            $this->assertSame($label, $kendaraan->status_kps_label);
        }
    }

    public function test_it_normalizes_status_blue_choices_and_legacy_values(): void
    {
        $cases = [
            'Tidak Ada' => 'Tidak Ada',
            '>30 hari keterlambatan' => '>30 hari keterlambatan',
            '>15 hari keterlambatan' => '>15 hari keterlambatan',
            '0 hari keterlambatan' => '0 hari keterlambatan',
            'Terdaftar' => '0 hari keterlambatan',
            'Tidak Terdaftar' => 'Tidak Ada',
            '10' => 'Tidak Ada',
            '5' => '>15 hari keterlambatan',
            '0' => '0 hari keterlambatan',
        ];

        foreach ($cases as $input => $expected) {
            $prepared = (new KendaraanImport())->prepareForValidation([
                'status_blue' => $input,
            ], 2);

            $this->assertSame($expected, $prepared['status_blue']);
        }
    }

    public function test_status_blue_choices_preserve_the_label_and_score(): void
    {
        $choices = [
            'Tidak Ada' => 10,
            '>30 hari keterlambatan' => 10,
            '>15 hari keterlambatan' => 5,
            '0 hari keterlambatan' => 0,
        ];

        foreach ($choices as $label => $score) {
            $kendaraan = new Kendaraan(['status_blue' => $label]);

            $this->assertSame($score, (int) $kendaraan->status_blue);
            $this->assertSame($label, $kendaraan->status_blue_label);
        }
    }

    public function test_it_displays_status_values_as_labels(): void
    {
        $kendaraan = new Kendaraan([
            'status_kps' => 0,
            'status_blue' => 10,
        ]);

        $this->assertSame('0 hari keterlambatan', $kendaraan->status_kps_label);
        $this->assertSame('Tidak Ada', $kendaraan->status_blue_label);
    }

    public function test_it_displays_blank_statuses_as_unset(): void
    {
        $kendaraan = new Kendaraan([
            'status_kps' => null,
            'status_blue' => null,
        ]);

        $this->assertSame('-', $kendaraan->status_kps_label);
        $this->assertSame('-', $kendaraan->status_blue_label);
    }

    public function test_inspection_choices_store_the_requested_weights(): void
    {
        $weights = [
            'Tidak Pernah Inspeksi' => 2,
            '< Jadwal Keberangkatan/ Kedatangan' => 1,
            '> Jadwal Keberangkatan/ Kedatangan' => 1,
            'Setiap Keberangkatan/ Kedatangan' => 0,
        ];

        foreach ($weights as $label => $weight) {
            $inspeksi = new Inspeksi(['inspeksi_label' => $label]);
            $this->assertSame($weight, $inspeksi->inspeksi);
        }
    }

    public function test_vehicle_type_scores_display_their_labels(): void
    {
        $labels = [
            '0.5' => 'Minibus/Truk 1.1',
            '1.0' => 'Medium Bus/Truk 1.2',
            '1.5' => 'Big Bus/Truk 11.2/Truk 1.22',
            '2.5' => 'Tidak Ada / Lainnya',
        ];

        foreach ($labels as $score => $label) {
            $kendaraan = new Kendaraan(['jenis_kendaraan' => $score]);
            $this->assertSame($label, $kendaraan->jenis_kendaraan_label);
        }
    }

    public function test_vehicle_age_scores_display_their_labels(): void
    {
        $labels = [
            '0' => '<5 Tahun',
            '1.5' => '5 s.d <10 Tahun',
            '2.5' => '10 s.d <15 Tahun',
            '3.5' => 'Tidak Ada / Lainnya',
        ];

        foreach ($labels as $score => $label) {
            $kendaraan = new Kendaraan(['umur_kendaraan' => $score]);
            $this->assertSame($label, $kendaraan->umur_kendaraan_label);
        }
    }

    public function test_trayek_scores_display_their_labels(): void
    {
        $labels = [
            '1' => 'AKDP',
            '2.5' => 'AKAP',
            '4' => 'Tidak Ada / Lainnya',
        ];

        foreach ($labels as $score => $label) {
            $kendaraan = new Kendaraan(['trayek' => $score]);
            $this->assertSame($label, $kendaraan->trayek_label);
        }
    }

    public function test_service_scores_display_their_labels(): void
    {
        $labels = [
            '0' => '12x',
            '1' => '9x',
            '2' => '6x',
            '3' => '3x',
            '3.5' => '1x',
            '4' => 'Tidak Pernah / Lainnya',
        ];

        foreach ($labels as $score => $label) {
            $kendaraan = new Kendaraan(['service' => $score]);
            $this->assertSame($label, $kendaraan->service_label);
        }
    }

    public function test_annual_distance_scores_display_their_labels(): void
    {
        $labels = [
            '1' => '<5.475 km',
            '1.5' => '<10.950 km',
            '2' => '<21.900 km',
            '2.5' => '<48.800 km',
            '3' => '<87.600 km',
            '3.5' => '<131.400 km',
            '4' => 'Lainnya',
        ];

        foreach ($labels as $score => $label) {
            $kendaraan = new Kendaraan(['jarak_tempuh' => $score]);
            $this->assertSame($label, $kendaraan->jarak_tempuh_label);
        }
    }

    public function test_it_normalizes_numeric_options_stored_as_decimal_values(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'jenis_kendaraan' => '1.0',
            'trayek' => '1.0',
            'service' => '3.0',
            'jarak_tempuh' => '2.0',
        ], 2);

        $this->assertSame('1', $prepared['jenis_kendaraan']);
        $this->assertSame('1', $prepared['trayek']);
        $this->assertSame('3', $prepared['service']);
        $this->assertSame('2', $prepared['jarak_tempuh']);
    }

    public function test_it_ignores_legacy_vehicle_inspection_columns(): void
    {
        $prepared = (new KendaraanImport())->prepareForValidation([
            'inspeksi' => '3',
            'inspeksi_label' => 'Setiap Keberangkatan',
        ], 2);

        $this->assertArrayNotHasKey('inspeksi', $prepared);
        $this->assertArrayNotHasKey('inspeksi_label', $prepared);
        $this->assertArrayNotHasKey('inspeksi_label', (new KendaraanImport())->rules());
    }
}
