<?php

namespace Tests\Unit;

use App\Imports\PengemudiImport;
use PHPUnit\Framework\TestCase;

class PengemudiImportTest extends TestCase
{
    public function test_it_normalizes_sim_and_training_frequency_choices_to_scores(): void
    {
        $prepared = (new PengemudiImport())->prepareForValidation([
            'sim' => 'Tidak Sesuai',
            'pelatihan' => 'Tidak Ada',
        ], 2);

        $this->assertSame('4', $prepared['sim']);
        $this->assertSame('3', $prepared['pelatihan']);

        $prepared = (new PengemudiImport())->prepareForValidation([
            'sim' => 'Sesuai',
            'pelatihan' => '1x dalam 1 Tahun',
        ], 3);

        $this->assertSame('0', $prepared['sim']);
        $this->assertSame('2', $prepared['pelatihan']);

        foreach ([
            '2x dalam 1 Tahun' => '1',
            '>2x dalam 1 Tahun' => '0',
        ] as $choice => $score) {
            $prepared = (new PengemudiImport())->prepareForValidation([
                'pelatihan' => $choice,
            ], 4);
            $this->assertSame($score, $prepared['pelatihan']);
        }

        $prepared = (new PengemudiImport())->prepareForValidation([
            'sim' => '10',
        ], 4);

        $this->assertSame('4', $prepared['sim']);
        foreach (['0', '0.0', '0,0'] as $score) {
            $prepared = (new PengemudiImport())->prepareForValidation(['pelatihan' => $score], 4);
            $this->assertSame('0', $prepared['pelatihan']);
        }
        $prepared = (new PengemudiImport())->prepareForValidation(['pelatihan' => '10'], 4);
        $this->assertSame('3', $prepared['pelatihan']);
        $prepared = (new PengemudiImport())->prepareForValidation(['pelatihan' => 'Ada'], 4);
        $this->assertNull($prepared['pelatihan']);
    }

    public function test_it_keeps_legacy_import_values_compatible(): void
    {
        $prepared = (new PengemudiImport())->prepareForValidation([
            'sim' => 'B1 Umum',
            'pendidikan' => '2',
            'pelatihan' => 'Tidak Ada',
        ], 2);

        $this->assertSame('0', $prepared['sim']);
        $this->assertSame('SMA', $prepared['pendidikan']);
        $this->assertSame('3', $prepared['pelatihan']);
    }

    public function test_it_normalizes_education_choices_and_clears_the_removed_other_option(): void
    {
        $import = new PengemudiImport();

        foreach ([
            'Tidak Ada' => 'Tidak Ada',
            'SD' => 'SD',
            'SMP' => 'SMP',
            'SMA/SMK' => 'SMA',
            'Sarjana' => 'Sarjana',
        ] as $input => $expected) {
            $prepared = $import->prepareForValidation(['pendidikan' => $input], 2);
            $this->assertSame($expected, $prepared['pendidikan']);
        }

        $prepared = $import->prepareForValidation(['pendidikan' => 'Lainnya'], 2);
        $this->assertNull($prepared['pendidikan']);
    }

    public function test_it_normalizes_health_certificate_choices_to_scores(): void
    {
        $import = new PengemudiImport();

        foreach ([
            'Tidak Ada' => '3',
            'Baik Salah Satu' => '1.5',
            'Baik Semua' => '0',
            '1,5' => '1.5',
            '1.50' => '1.5',
        ] as $choice => $score) {
            $prepared = $import->prepareForValidation(['sk_jiwa_rohani' => $choice], 2);
            $this->assertSame($score, $prepared['sk_jiwa_rohani']);
        }

        $prepared = $import->prepareForValidation(['sk_jiwa_rohani' => 'Ada'], 2);
        $this->assertNull($prepared['sk_jiwa_rohani']);
    }

    public function test_it_imports_only_the_first_input_sheet(): void
    {
        $import = new PengemudiImport();

        $this->assertSame([0], array_keys($import->sheets()));
    }

    public function test_empty_scored_fields_default_to_the_highest_values(): void
    {
        $prepared = (new PengemudiImport())->prepareForValidation([], 2);

        $this->assertSame('4', $prepared['sim']);
        $this->assertSame('Tidak Ada', $prepared['pendidikan']);
        $this->assertSame('3', $prepared['pelatihan']);
        $this->assertSame('3', $prepared['sk_jiwa_rohani']);
    }

    public function test_driver_name_is_optional_but_rows_without_a_vehicle_reference_are_skipped(): void
    {
        $import = new PengemudiImport();
        $rules = $import->rules();

        $this->assertContains('nullable', $rules['nama_pengemudi']);
        $this->assertNotContains('required', $rules['nama_pengemudi']);
        $this->assertContains('nullable', $rules['plat_nomor']);
        $this->assertNotContains('required_without:kendaraan_id', $rules['plat_nomor']);
        $this->assertCount(3, $rules['plat_nomor']);
        $this->assertContains('nullable', $rules['pelatihan']);
        $this->assertContains('nullable', $rules['sk_jiwa_rohani']);

        $prepared = $import->prepareForValidation([
            'nama_pengemudi' => ' ',
            'plat_nomor' => '',
        ], 2);

        $this->assertNull($prepared['nama_pengemudi']);
        $this->assertNull($prepared['plat_nomor']);

        $this->assertTrue($import->isEmptyWhen($prepared));
        $this->assertFalse($import->isEmptyWhen(['kendaraan_id' => '1']));
    }
}
