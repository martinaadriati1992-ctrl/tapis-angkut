<?php

namespace Tests\Feature;

use App\Charts\NilaiPerusahaanHorizontalBarChart;
use App\Models\Kendaraan;
use App\Models\Pengemudi;
use App\Models\Perusahaan;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NilaiPerusahaanHorizontalBarChartTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');
            $table->string('no_izin_penyelenggara')->nullable();
            $table->integer('status_smkpau_perusahaan')->nullable();
            $table->timestamps();
        });
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->decimal('jenis_kendaraan', 2, 1)->nullable();
            $table->decimal('umur_kendaraan', 2, 1)->nullable();
            $table->decimal('trayek', 2, 1)->nullable();
            $table->decimal('service', 2, 1)->nullable();
            $table->decimal('jarak_tempuh', 2, 1)->nullable();
            $table->integer('status_kps')->nullable();
            $table->string('status_kps_label')->nullable();
            $table->integer('status_blue')->nullable();
            $table->string('status_blue_label')->nullable();
            $table->timestamps();
        });
        Schema::create('pengemudis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('sim')->nullable();
            $table->decimal('pendidikan', 2, 1)->nullable();
            $table->integer('pelatihan')->nullable();
            $table->decimal('sk_jiwa_rohani', 2, 1)->nullable();
            $table->timestamps();
        });
        Schema::create('kecelakaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->decimal('kendaraan_terlibat', 4, 2)->nullable();
            $table->integer('status_meninggal_dunia')->nullable();
            $table->decimal('status_luka_berat', 3, 1)->nullable();
            $table->decimal('status_luka_ringan', 3, 2)->nullable();
            $table->string('tingkat_kerusakan_kendaraan')->nullable();
            $table->decimal('skor_tingkat_kerusakan_kendaraan', 4, 2)->nullable();
            $table->decimal('waktu_penyelesaian_kecelakaan', 4, 2)->nullable();
            $table->string('peran_dalam_kejadian')->nullable();
            $table->integer('skor_peran_dalam_kejadian')->nullable();
        });
        Schema::create('inspeksis', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('inspeksi')->nullable();
            $table->string('inspeksi_label')->nullable();
            $table->string('temuan')->nullable();
            $table->decimal('temuan_score', 2, 1)->nullable();
            $table->decimal('sanksi', 3, 1)->nullable();
            $table->string('sanksi_label')->nullable();
        });
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->decimal('status_penutupan', 3, 1)->nullable();
        });
    }

    public function test_company_uses_the_worst_driver_training_frequency_score(): void
    {
        $companyWithTrainedDriver = Perusahaan::create([
            'nama_perusahaan' => 'Company with trained driver',
            'no_izin_penyelenggara' => 'LICENSE-1',
            'status_smkpau_perusahaan' => 0,
        ]);
        $companyWithoutTrainedDriver = Perusahaan::create([
            'nama_perusahaan' => 'Company without trained driver',
            'no_izin_penyelenggara' => 'LICENSE-2',
            'status_smkpau_perusahaan' => 0,
        ]);
        $companyWithMixedTraining = Perusahaan::create([
            'nama_perusahaan' => 'Company with mixed training',
            'no_izin_penyelenggara' => 'LICENSE-3',
            'status_smkpau_perusahaan' => 0,
        ]);

        $trainedCompanyVehicle = Kendaraan::create([
            'perusahaan_id' => $companyWithTrainedDriver->id,
        ]);
        $secondTrainedCompanyVehicle = Kendaraan::create([
            'perusahaan_id' => $companyWithTrainedDriver->id,
        ]);
        $untrainedCompanyVehicle = Kendaraan::create([
            'perusahaan_id' => $companyWithoutTrainedDriver->id,
        ]);
        $mixedTrainingVehicle = Kendaraan::create([
            'perusahaan_id' => $companyWithMixedTraining->id,
        ]);
        DB::table('inspeksis')->insert([
            [
                'perusahaan_id' => $companyWithTrainedDriver->id,
                'kendaraan_id' => $trainedCompanyVehicle->id,
                'inspeksi' => 1,
                'inspeksi_label' => '< Jadwal Keberangkatan/ Kedatangan',
            ],
            [
                'perusahaan_id' => $companyWithTrainedDriver->id,
                'kendaraan_id' => $secondTrainedCompanyVehicle->id,
                'inspeksi' => 1,
                'inspeksi_label' => '> Jadwal Keberangkatan/ Kedatangan',
            ],
            [
                'perusahaan_id' => $companyWithoutTrainedDriver->id,
                'kendaraan_id' => $untrainedCompanyVehicle->id,
                'inspeksi' => 2,
                'inspeksi_label' => 'Tidak Pernah Inspeksi',
            ],
        ]);

        Pengemudi::create(['kendaraan_id' => $trainedCompanyVehicle->id, 'pelatihan' => 0]);
        Pengemudi::create(['kendaraan_id' => $trainedCompanyVehicle->id, 'pelatihan' => 0]);
        Pengemudi::create(['kendaraan_id' => $untrainedCompanyVehicle->id, 'pelatihan' => 3]);
        Pengemudi::create(['kendaraan_id' => $mixedTrainingVehicle->id, 'pelatihan' => 1]);
        Pengemudi::create(['kendaraan_id' => $mixedTrainingVehicle->id, 'pelatihan' => 2]);

        $companies = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))
            ->build()['companies'];

        $this->assertSame(
            0.0,
            $companies->firstWhere('name', 'Company with trained driver')['scores']['pelatihan']
        );
        $this->assertSame(
            3.0,
            $companies->firstWhere('name', 'Company without trained driver')['scores']['pelatihan']
        );
        $this->assertSame(
            2.0,
            $companies->firstWhere('name', 'Company with mixed training')['scores']['pelatihan']
        );
        $companyWithTrainedDriver = $companies->firstWhere('name', 'Company with trained driver');
        $this->assertSame(1.0, $companyWithTrainedDriver['scores']['inspeksi']);
        $this->assertContains($companyWithTrainedDriver['inspeksi_label'], [
            '< Jadwal Keberangkatan/ Kedatangan',
            '> Jadwal Keberangkatan/ Kedatangan',
        ]);
    }

    public function test_permit_number_scores_zero_when_filled_and_six_when_blank(): void
    {
        Perusahaan::create([
            'nama_perusahaan' => 'Company with permit',
            'no_izin_penyelenggara' => 'LICENSE-1',
            'status_smkpau_perusahaan' => 0,
        ]);
        Perusahaan::create([
            'nama_perusahaan' => 'Company with blank permit',
            'no_izin_penyelenggara' => '   ',
            'status_smkpau_perusahaan' => 0,
        ]);
        Perusahaan::create([
            'nama_perusahaan' => 'Company without permit',
            'no_izin_penyelenggara' => null,
            'status_smkpau_perusahaan' => 0,
        ]);

        $companies = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))
            ->build()['companies'];

        $this->assertSame(
            0.0,
            $companies->firstWhere('name', 'Company with permit')['scores']['no_izin_penyelenggara']
        );
        $this->assertSame(
            6.0,
            $companies->firstWhere('name', 'Company with blank permit')['scores']['no_izin_penyelenggara']
        );
        $this->assertSame(
            6.0,
            $companies->firstWhere('name', 'Company without permit')['scores']['no_izin_penyelenggara']
        );
    }

    public function test_smkpau_status_score_uses_the_new_values(): void
    {
        foreach ([0, 2, 4] as $status) {
            Perusahaan::create([
                'nama_perusahaan' => 'Company SMKPAU ' . $status,
                'no_izin_penyelenggara' => 'LICENSE-' . $status,
                'status_smkpau_perusahaan' => $status,
            ]);
        }

        $companies = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))
            ->build()['companies'];

        foreach ([0, 2, 4] as $status) {
            $this->assertSame(
                (float) $status,
                $companies->firstWhere('name', 'Company SMKPAU ' . $status)['scores']['status_smkpau']
            );
        }
    }

    public function test_total_percentage_is_zero_when_all_twenty_four_indicator_scores_are_zero(): void
    {
        $company = Perusahaan::create([
            'nama_perusahaan' => 'Company with zero indicators',
            'no_izin_penyelenggara' => 'LICENSE-1',
            'status_smkpau_perusahaan' => 0,
        ]);
        $this->addIndicatorRecords($company, 0);

        $companyScore = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))
            ->build()['companies']
            ->firstWhere('name', 'Company with zero indicators');

        $this->assertCount(24, $companyScore['scores']);
        $this->assertSame([], array_filter($companyScore['scores']));
        $this->assertSame(0.0, $companyScore['total_percentage']);
        $this->assertTrue($companyScore['has_risk_data']);
        $this->assertSame('Aman', $companyScore['status_resiko']['label']);
    }

    public function test_blank_entity_scores_use_their_configured_defaults(): void
    {
        $companyWithoutRecords = Perusahaan::create([
            'nama_perusahaan' => 'Company without records',
            'no_izin_penyelenggara' => 'LICENSE-1',
            'status_smkpau_perusahaan' => 0,
        ]);
        $companyWithBlankRecords = Perusahaan::create([
            'nama_perusahaan' => 'Company with blank records',
            'no_izin_penyelenggara' => 'LICENSE-2',
            'status_smkpau_perusahaan' => 0,
        ]);
        $this->addIndicatorRecords($companyWithBlankRecords, null);

        $companies = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))
            ->build()['companies'];
        $defaultScores = [
            'no_izin_penyelenggara' => 0.0,
            'status_smkpau' => 0.0,
            'jenis_kendaraan' => 2.5,
            'umur_kendaraan' => 3.5,
            'trayek' => 4.0,
            'status_kps' => 10.0,
            'status_blue' => 10.0,
            'service' => 4.0,
            'jarak_tempuh' => 4.0,
            'sim' => 4.0,
            'pendidikan' => 2.0,
            'pelatihan' => 3.0,
            'sk_jiwa_rohani' => 3.0,
            'temuan' => 7.5,
            'inspeksi' => 2.0,
            'sanksi' => 10.5,
            'peran_dalam_kejadian' => 0.0,
            'kendaraan_terlibat' => 0.0,
            'status_meninggal_dunia' => 0.0,
            'status_luka_berat' => 0.0,
            'status_luka_ringan' => 0.0,
            'tingkat_kerusakan_kendaraan' => 0.0,
            'waktu_penyelesaian_kecelakaan' => 0.0,
            'status_penutupan' => 5.0,
        ];

        $companyWithoutRecords = $companies->firstWhere('name', 'Company without records');
        $this->assertSame($defaultScores, $companyWithoutRecords['scores']);
        $this->assertSame(62.5, $companyWithoutRecords['total_percentage']);
        $this->assertTrue($companyWithoutRecords['has_risk_data']);
        $this->assertSame('Cukup Beresiko', $companyWithoutRecords['status_resiko']['label']);

        $companyWithBlankRecords = $companies->firstWhere('name', 'Company with blank records');
        $this->assertSame($defaultScores, $companyWithBlankRecords['scores']);
        $this->assertSame(62.5, $companyWithBlankRecords['total_percentage']);
        $this->assertTrue($companyWithBlankRecords['has_risk_data']);
        $this->assertSame('Cukup Beresiko', $companyWithBlankRecords['status_resiko']['label']);
    }

    public function test_chart_orders_companies_from_lowest_to_highest_risk(): void
    {
        $safeCompany = Perusahaan::create([
            'nama_perusahaan' => 'Aman',
            'no_izin_penyelenggara' => 'LICENSE-1',
            'status_smkpau_perusahaan' => 0,
        ]);
        $this->addIndicatorRecords($safeCompany, 0);
        $highRiskCompany = Perusahaan::create([
            'nama_perusahaan' => 'Sangat Beresiko',
            'no_izin_penyelenggara' => null,
            'status_smkpau_perusahaan' => 4,
        ]);

        $vehicle = Kendaraan::create([
            'perusahaan_id' => $highRiskCompany->id,
            'jenis_kendaraan' => 2.5,
            'umur_kendaraan' => 3.5,
            'trayek' => 4,
            'jarak_tempuh' => 4,
            'service' => 4,
            'status_kps' => 10,
            'status_blue' => 10,
        ]);
        Pengemudi::create([
            'kendaraan_id' => $vehicle->id,
            'sim' => 4,
            'pendidikan' => 2,
            'pelatihan' => 3,
            'sk_jiwa_rohani' => 3,
        ]);
        DB::table('kecelakaans')->insert([
            'perusahaan_id' => $highRiskCompany->id,
            'peran_dalam_kejadian' => 'Sebagai Penyebab Kecelakaan',
            'skor_peran_dalam_kejadian' => 3,
            'kendaraan_terlibat' => 2.25,
            'status_meninggal_dunia' => 3,
            'status_luka_berat' => 1.5,
            'status_luka_ringan' => 0.75,
            'tingkat_kerusakan_kendaraan' => 'Rusak Berat',
            'skor_tingkat_kerusakan_kendaraan' => 2.25,
            'waktu_penyelesaian_kecelakaan' => 2.25,
        ]);
        DB::table('inspeksis')->insert([
            'perusahaan_id' => $highRiskCompany->id,
            'inspeksi' => 2,
            'inspeksi_label' => 'Tidak Pernah Inspeksi',
            'temuan' => 'Pelanggaran Berat',
            'temuan_score' => 7.5,
            'sanksi' => 10.5,
            'sanksi_label' => 'Tilang dan Dilarang Operasional',
        ]);
        DB::table('pemeriksaans')->insert([
            'perusahaan_id' => $highRiskCompany->id,
            'status_penutupan' => 5,
        ]);
        $this->addIndicatorRecords($highRiskCompany, 0);
        $result = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))->build();
        $chartData = $result['chart']->getOptions()['series'][0]['data'];

        $this->assertSame(['Aman', 'Sangat Beresiko'], array_column($chartData, 'x'));
        $this->assertSame([0.0, 70.8], array_column($chartData, 'y'));
        $this->assertSame('Sangat Beresiko', $result['companies']->first()['name']);
        $highRiskScores = $result['companies']->firstWhere('name', 'Sangat Beresiko')['scores'];
        $this->assertCount(24, $highRiskScores);
        $this->assertSame(2.5, $highRiskScores['jenis_kendaraan']);
        $this->assertSame(3.5, $highRiskScores['umur_kendaraan']);
        $this->assertSame(4.0, $highRiskScores['trayek']);
        $this->assertSame(4.0, $highRiskScores['jarak_tempuh']);
        $this->assertSame(2.0, $highRiskScores['pendidikan']);
        $this->assertSame(3.0, $highRiskScores['sk_jiwa_rohani']);
        $this->assertSame(5.0, $highRiskScores['status_penutupan']);
        $this->assertSame(0.0, $highRiskScores['peran_dalam_kejadian']);
        $this->assertSame(0.0, $highRiskScores['kendaraan_terlibat']);
        $this->assertSame(0.0, $highRiskScores['status_meninggal_dunia']);
        $this->assertSame(0.0, $highRiskScores['status_luka_berat']);
        $this->assertSame(0.0, $highRiskScores['status_luka_ringan']);
        $this->assertSame(0.0, $highRiskScores['tingkat_kerusakan_kendaraan']);
        $this->assertSame(0.0, $highRiskScores['waktu_penyelesaian_kecelakaan']);
    }

    public function test_highest_company_uses_the_bottom_chart_position_when_risk_scores_tie(): void
    {
        Perusahaan::create(['nama_perusahaan' => 'Company A']);
        Perusahaan::create(['nama_perusahaan' => 'Company Z']);

        $result = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))->build();
        $chartData = $result['chart']->getOptions()['series'][0]['data'];

        $this->assertSame(['Company A', 'Company Z'], array_column($chartData, 'x'));
        $this->assertSame('Company Z', $result['highest_company']['name']);
        $this->assertSame('Company A', $result['lowest_company']['name']);
    }

    private function addIndicatorRecords(Perusahaan $company, ?int $value): void
    {
        $vehicle = Kendaraan::create([
            'perusahaan_id' => $company->id,
            'jenis_kendaraan' => $value,
            'umur_kendaraan' => $value,
            'trayek' => $value,
            'service' => $value,
            'status_kps' => $value,
            'status_blue' => $value,
            'jarak_tempuh' => $value,
        ]);
        Pengemudi::create([
            'kendaraan_id' => $vehicle->id,
            'sim' => $value,
            'pendidikan' => $value,
            'pelatihan' => $value,
            'sk_jiwa_rohani' => $value,
        ]);
        DB::table('kecelakaans')->insert([
            'perusahaan_id' => $company->id,
            'peran_dalam_kejadian' => $value === null ? null : 'Tidak Ada',
            'skor_peran_dalam_kejadian' => $value === null ? null : 0,
            'kendaraan_terlibat' => $value,
            'status_meninggal_dunia' => $value,
            'status_luka_berat' => $value,
            'status_luka_ringan' => $value,
            'tingkat_kerusakan_kendaraan' => $value === null ? null : 'Tidak Ada',
            'skor_tingkat_kerusakan_kendaraan' => $value,
            'waktu_penyelesaian_kecelakaan' => $value,
        ]);
        DB::table('inspeksis')->insert([
            'perusahaan_id' => $company->id,
            'inspeksi' => $value,
            'temuan_score' => $value,
            'sanksi' => $value,
        ]);
        DB::table('pemeriksaans')->insert([
            'perusahaan_id' => $company->id,
            'status_penutupan' => $value,
        ]);
    }
}
