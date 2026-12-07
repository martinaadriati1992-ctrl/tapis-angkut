<?php

namespace Tests\Unit;

use App\Imports\InspeksiImport;
use App\Models\Inspeksi;
use PHPUnit\Framework\TestCase;

class InspeksiImportTest extends TestCase
{
    public function test_it_normalizes_sanction_labels_to_canonical_values(): void
    {
        $import = new InspeksiImport();
        $labels = [
            'Tilang dan Dilarang Operasional' => 'Tilang dan Dilarang Operasional',
            'Dilarang Operasional' => 'Dilarang Operasional',
            'Peringatan/Tilang' => 'Peringatan/ Tilang',
            'Diizinkan Operasional' => 'Diizinkan Operasional',
        ];

        foreach ($labels as $input => $label) {
            $prepared = $import->prepareForValidation(['sanksi' => $input], 2);

            $this->assertSame($label, $prepared['sanksi']);
        }
    }

    public function test_it_maps_legacy_and_numeric_sanction_values_to_labels(): void
    {
        $cases = [
            15 => 'Dilarang Operasional',
            10 => 'Peringatan/ Tilang',
            0 => 'Diizinkan Operasional',
            '10.5' => 'Tilang dan Dilarang Operasional',
            '7.5' => 'Dilarang Operasional',
            5 => 'Peringatan/ Tilang',
        ];

        foreach ($cases as $input => $label) {
            $prepared = (new InspeksiImport())->prepareForValidation(['sanksi' => $input], 2);

            $this->assertSame($label, $prepared['sanksi']);
        }
    }

    public function test_it_normalizes_comma_decimal_scores_from_excel(): void
    {
        $prepared = (new InspeksiImport())->prepareForValidation([
            'sanksi' => '10,5',
            'temuan' => '7,5',
        ], 2);

        $this->assertSame('Tilang dan Dilarang Operasional', $prepared['sanksi']);
        $this->assertSame('Pelanggaran Berat', $prepared['temuan']);
    }

    public function test_empty_scored_fields_default_to_the_highest_values(): void
    {
        $prepared = (new InspeksiImport())->prepareForValidation([], 2);

        $this->assertSame('Pelanggaran Berat', $prepared['temuan']);
        $this->assertSame('Tilang dan Dilarang Operasional', $prepared['sanksi']);
        $this->assertSame('Tidak Pernah Inspeksi', $prepared['inspeksi_label']);
    }

    public function test_it_assigns_scores_to_sanction_labels(): void
    {
        foreach (Inspeksi::SANKSI_SCORES as $label => $score) {
            $inspection = new Inspeksi(['sanksi_label' => $label]);

            $this->assertSame($label, $inspection->sanksi_label);
            $this->assertSame((float) $score, $inspection->sanksi);
        }
    }

    public function test_new_inspection_has_no_preselected_sanction(): void
    {
        $inspection = new Inspeksi();

        $this->assertNull($inspection->sanksi);
        $this->assertNull($inspection->sanksi_label);
    }

    public function test_it_normalizes_inspection_intensity_labels_and_scores(): void
    {
        $cases = [
            'Tidak Pernah Inspeksi' => ['Tidak Pernah Inspeksi', 2],
            '< Jadwal Keberangkatan/ Kedatangan' => ['< Jadwal Keberangkatan/ Kedatangan', 1],
            '> Jadwal Keberangkatan/ Kedatangan' => ['> Jadwal Keberangkatan/ Kedatangan', 1],
            'Setiap Keberangkatan/ Kedatangan' => ['Setiap Keberangkatan/ Kedatangan', 0],
            '1' => ['< Jadwal Keberangkatan/ Kedatangan', 1],
        ];

        foreach ($cases as $input => [$label, $score]) {
            $prepared = (new InspeksiImport())->prepareForValidation([
                'inspeksi_label' => $input,
            ], 2);
            $inspection = new Inspeksi(['inspeksi_label' => $prepared['inspeksi_label']]);

            $this->assertSame($label, $inspection->inspeksi_label);
            $this->assertSame($score, $inspection->inspeksi);
        }
    }

    public function test_it_assigns_scores_to_inspection_finding_labels(): void
    {
        foreach (Inspeksi::TEMUAN_SCORES as $label => $score) {
            $inspection = new Inspeksi(['temuan' => $label]);

            $this->assertSame($label, $inspection->temuan);
            $this->assertSame((float) $score, $inspection->temuan_score);
        }
    }

    public function test_it_normalizes_vehicle_id_without_accident_fields(): void
    {
        $prepared = (new InspeksiImport())->prepareForValidation([
            'kendaraan_id' => 42.0,
            'plat_nomor' => ' B 1234 CD ',
        ], 2);

        $this->assertSame(42, $prepared['kendaraan_id']);
        $this->assertSame('B 1234 CD', $prepared['plat_nomor']);
        $this->assertArrayNotHasKey('kecelakaan_id', $prepared);
        $this->assertArrayNotHasKey('lokasi_kecelakaan', $prepared);
        $this->assertArrayNotHasKey('waktu_kecelakaan', $prepared);
    }

    public function test_it_imports_only_the_first_input_sheet(): void
    {
        $import = new InspeksiImport();

        $this->assertSame([0], array_keys($import->sheets()));
    }
}
