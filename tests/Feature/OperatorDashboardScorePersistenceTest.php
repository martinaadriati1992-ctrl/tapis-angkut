<?php

namespace Tests\Feature;

use App\Charts\NilaiPerusahaanHorizontalBarChart;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class OperatorDashboardScorePersistenceTest extends TestCase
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
        $this->withoutMiddleware();
        View::share('errors', new ViewErrorBag());

        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');
            $table->string('alamat_perusahaan')->nullable();
            $table->string('no_izin_penyelenggara', 20)->nullable();
            $table->unsignedSmallInteger('status_smkpau_perusahaan')->nullable();
            $table->timestamps();
        });
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->string('nama_perusahaan')->nullable();
            $table->string('alamat_perusahaan')->nullable();
            $table->unsignedSmallInteger('status_smkpau_perusahaan')->nullable();
            $table->string('plat_nomor')->nullable();
            $table->decimal('jenis_kendaraan', 2, 1)->nullable();
            $table->decimal('umur_kendaraan', 2, 1)->nullable();
            $table->decimal('trayek', 2, 1)->nullable();
            $table->decimal('service', 2, 1)->nullable();
            $table->decimal('jarak_tempuh', 2, 1)->nullable();
            $table->date('tanggal_akhir_kps')->nullable();
            $table->date('tanggal_akhir_blue')->nullable();
            $table->unsignedSmallInteger('status_kps')->nullable();
            $table->string('status_kps_label')->nullable();
            $table->unsignedSmallInteger('status_blue')->nullable();
            $table->string('status_blue_label')->nullable();
            $table->timestamps();
        });
        Schema::create('pengemudis', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('kendaraan_id')->nullable();
            $table->string('nama_pengemudi')->nullable();
            $table->unsignedSmallInteger('sim')->nullable();
            $table->decimal('pendidikan', 2, 1)->nullable();
            $table->string('pendidikan_label')->nullable();
            $table->unsignedSmallInteger('pelatihan')->nullable();
            $table->decimal('sk_jiwa_rohani', 2, 1)->nullable();
            $table->timestamps();
        });
        Schema::create('kecelakaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->decimal('kendaraan_terlibat', 4, 2)->nullable();
            $table->unsignedSmallInteger('status_meninggal_dunia')->nullable();
            $table->decimal('status_luka_berat', 3, 1)->nullable();
            $table->decimal('status_luka_ringan', 3, 2)->nullable();
            $table->string('tingkat_kerusakan_kendaraan')->nullable();
            $table->decimal('skor_tingkat_kerusakan_kendaraan', 4, 2)->nullable();
            $table->decimal('waktu_penyelesaian_kecelakaan', 4, 2)->nullable();
            $table->string('peran_dalam_kejadian')->nullable();
            $table->unsignedSmallInteger('skor_peran_dalam_kejadian')->nullable();
            $table->string('lokasi')->nullable();
            $table->dateTime('waktu')->nullable();
            $table->timestamps();
        });
        Schema::create('inspeksis', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->string('temuan')->nullable();
            $table->decimal('temuan_score', 2, 1)->nullable();
            $table->unsignedSmallInteger('inspeksi')->nullable();
            $table->string('inspeksi_label')->nullable();
            $table->decimal('sanksi', 3, 1)->nullable();
            $table->string('sanksi_label')->nullable();
            $table->timestamps();
        });
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->decimal('status_penutupan', 3, 1)->nullable();
        });
    }

    public function test_unselected_company_vehicle_and_driver_scores_default_to_the_highest_values(): void
    {
        $this->post(route('perusahaan.store'), [
            'nama_perusahaan' => 'Perusahaan Default',
        ])->assertRedirect(route('perusahaan.index'));

        $perusahaanId = DB::table('perusahaans')
            ->where('nama_perusahaan', 'Perusahaan Default')
            ->value('id');
        $this->assertDatabaseHas('perusahaans', [
            'id' => $perusahaanId,
            'status_smkpau_perusahaan' => 4,
        ]);

        $this->post(route('kendaraan.store'), [
            'perusahaan_id' => $perusahaanId,
            'plat_nomor' => 'B 4321 EF',
        ])->assertRedirect(route('kendaraan.index'));

        $kendaraan = DB::table('kendaraans')->where('plat_nomor', 'B 4321 EF')->first();
        $this->assertSame(2.5, (float) $kendaraan->jenis_kendaraan);
        $this->assertSame(3.5, (float) $kendaraan->umur_kendaraan);
        $this->assertSame(4.0, (float) $kendaraan->trayek);
        $this->assertSame(10, (int) $kendaraan->status_kps);
        $this->assertSame('Tidak Ada', $kendaraan->status_kps_label);
        $this->assertSame(10, (int) $kendaraan->status_blue);
        $this->assertSame('Tidak Ada', $kendaraan->status_blue_label);
        $this->assertSame(4.0, (float) $kendaraan->service);
        $this->assertSame(4.0, (float) $kendaraan->jarak_tempuh);

        $this->post(route('pengemudi.store'), [
            'kendaraan_id' => $kendaraan->id,
            'nama_pengemudi' => 'Pengemudi Default',
        ])->assertRedirect(route('pengemudi.index'));

        $this->assertDatabaseHas('pengemudis', [
            'kendaraan_id' => $kendaraan->id,
            'nama_pengemudi' => 'Pengemudi Default',
            'sim' => 4,
            'pendidikan' => 2,
            'pendidikan_label' => 'Tidak Ada',
            'pelatihan' => 3,
            'sk_jiwa_rohani' => 3,
        ]);
    }

    public function test_vehicle_driver_and_inspection_scores_are_persisted_and_used_on_dashboard(): void
    {
        $now = now();
        $tanggalAkhirKps = today()->addDays(30)->toDateString();
        $tanggalAkhirKpsUpdate = today()->addDays(45)->toDateString();
        $tanggalAkhirBlue = today()->addDays(20)->toDateString();
        $tanggalAkhirBlueUpdate = today()->addDays(35)->toDateString();
        $perusahaanId = DB::table('perusahaans')->insertGetId([
            'nama_perusahaan' => 'Perusahaan Uji',
            'alamat_perusahaan' => 'Alamat Uji',
            'no_izin_penyelenggara' => 'IZIN-001',
            'status_smkpau_perusahaan' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $companyCreate = $this->get(route('perusahaan.create'))->assertOk();
        $companyCreateHtml = preg_replace('/\s+/', ' ', $companyCreate->getContent());
        $this->assertDoesNotMatchRegularExpression(
            '/type="radio" name="status_smkpau_perusahaan"[^>]*checked/',
            $companyCreateHtml
        );

        $companyEdit = $this->get(route('perusahaan.edit', $perusahaanId))->assertOk();
        $companyFormHtml = preg_replace('/\s+/', ' ', $companyEdit->getContent());
        $this->assertMatchesRegularExpression('/type="radio" name="status_smkpau_perusahaan" value="0"/', $companyFormHtml);
        $this->assertMatchesRegularExpression('/type="radio" name="status_smkpau_perusahaan" value="2"/', $companyFormHtml);
        $this->assertMatchesRegularExpression('/type="radio" name="status_smkpau_perusahaan" value="4"/', $companyFormHtml);
        $this->assertStringContainsString('Lulus', $companyFormHtml);
        $this->assertStringContainsString('Perbaikan', $companyFormHtml);
        $this->assertStringContainsString('Belum Mengajukan', $companyFormHtml);

        $vehicleCreate = $this->get(route('kendaraan.create'))->assertOk();
        $vehicleCreateHtml = preg_replace('/\s+/', ' ', $vehicleCreate->getContent());
        foreach (['status_kps', 'status_blue'] as $field) {
            $this->assertDoesNotMatchRegularExpression(
                '/type="radio" name="' . $field . '"[^>]*checked/',
                $vehicleCreateHtml
            );
        }

        $this->post(route('kendaraan.store'), [
            'perusahaan_id' => $perusahaanId,
            'plat_nomor' => 'B 1234 CD',
            'jenis_kendaraan' => '1.5',
            'umur_kendaraan' => '2.5',
            'tanggal_akhir_kps' => $tanggalAkhirKps,
            'tanggal_akhir_blue' => $tanggalAkhirBlue,
            'status_kps' => '>30 hari keterlambatan',
            'status_blue' => '>30 hari keterlambatan',
            'service' => '3.5',
        ])->assertRedirect(route('kendaraan.index'));

        $kendaraan = DB::table('kendaraans')->first();
        $this->assertSame(1.5, (float) $kendaraan->jenis_kendaraan);
        $this->assertSame(2.5, (float) $kendaraan->umur_kendaraan);
        $this->assertSame(3.5, (float) $kendaraan->service);
        $this->assertSame($tanggalAkhirKps, $kendaraan->tanggal_akhir_kps);
        $this->assertSame($tanggalAkhirBlue, $kendaraan->tanggal_akhir_blue);
        $this->assertSame(10, (int) $kendaraan->status_kps);
        $this->assertSame('>30 hari keterlambatan', $kendaraan->status_kps_label);
        $this->assertSame(10, (int) $kendaraan->status_blue);
        $this->assertSame('>30 hari keterlambatan', $kendaraan->status_blue_label);

        $this->put(route('kendaraan.update', $kendaraan->id), [
            'perusahaan_id' => $perusahaanId,
            'plat_nomor' => 'B 1234 CD',
            'tanggal_akhir_kps' => $tanggalAkhirKpsUpdate,
            'tanggal_akhir_blue' => $tanggalAkhirBlueUpdate,
            'status_blue' => '0 hari keterlambatan',
            'service' => '4',
        ])->assertRedirect(route('kendaraan.index'));
        $this->assertSame(
            4.0,
            (float) DB::table('kendaraans')->where('id', $kendaraan->id)->value('service')
        );
        $this->assertSame(
            $tanggalAkhirKpsUpdate,
            DB::table('kendaraans')->where('id', $kendaraan->id)->value('tanggal_akhir_kps')
        );
        $this->assertSame(
            $tanggalAkhirBlueUpdate,
            DB::table('kendaraans')->where('id', $kendaraan->id)->value('tanggal_akhir_blue')
        );
        $this->assertSame(
            '>30 hari keterlambatan',
            DB::table('kendaraans')->where('id', $kendaraan->id)->value('status_kps_label')
        );
        $this->assertSame(
            0,
            (int) DB::table('kendaraans')->where('id', $kendaraan->id)->value('status_blue')
        );
        $this->assertSame(
            '0 hari keterlambatan',
            DB::table('kendaraans')->where('id', $kendaraan->id)->value('status_blue_label')
        );
        $vehicleShowHtml = preg_replace(
            '/\s+/',
            ' ',
            $this->get(route('kendaraan.show', $kendaraan->id))->assertOk()->getContent()
        );
        $this->assertStringContainsString('TANGGAL AKHIR BLU-E', $vehicleShowHtml);
        $this->assertStringContainsString('SISA MASA BERLAKU BLU-E', $vehicleShowHtml);
        $this->assertStringContainsString(
            \Illuminate\Support\Carbon::parse($tanggalAkhirBlueUpdate)->format('d-m-Y'),
            $vehicleShowHtml
        );

        DB::table('kendaraans')->insert([
            'perusahaan_id' => $perusahaanId,
            'nama_perusahaan' => 'Perusahaan Uji',
            'alamat_perusahaan' => 'Alamat Uji',
            'status_smkpau_perusahaan' => 0,
            'plat_nomor' => 'B 5678 EF',
            'service' => 4,
            'status_kps' => 10,
            'status_blue' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $vehicleEditResponse = $this->get(route('kendaraan.edit', $kendaraan->id))->assertOk();
        $vehicleFormHtml = preg_replace('/\s+/', ' ', $vehicleEditResponse->getContent());
        $this->assertStringNotContainsString('name="inspeksi_label"', $vehicleFormHtml);
        $this->assertLessThan(
            strpos($vehicleFormHtml, '<b>Status KPS</b>'),
            strpos($vehicleFormHtml, '<b>Tanggal Akhir KPS</b>')
        );
        $this->assertStringContainsString('value="' . $tanggalAkhirKpsUpdate . '"', $vehicleFormHtml);
        $this->assertMatchesRegularExpression('/id="sisa_masa_berlaku_kps"[^>]*disabled/', $vehicleFormHtml);
        $this->assertStringContainsString('Sisa Masa Berlaku KPS', $vehicleFormHtml);
        $this->assertStringContainsString('value="' . $tanggalAkhirBlueUpdate . '"', $vehicleFormHtml);
        $this->assertMatchesRegularExpression('/id="sisa_masa_berlaku_blue"[^>]*disabled/', $vehicleFormHtml);
        $this->assertStringContainsString('Sisa Masa Berlaku Blu-E', $vehicleFormHtml);
        $this->assertLessThan(
            strpos($vehicleFormHtml, '<b>Status Blu-E</b>'),
            strpos($vehicleFormHtml, '<b>Tanggal Akhir Blu-E</b>')
        );
        foreach ([
            'Tidak Ada',
            '&gt;30 hari keterlambatan',
            '&gt;15 hari keterlambatan',
            '0 hari keterlambatan',
        ] as $statusKpsChoice) {
            $this->assertStringContainsString('value="' . $statusKpsChoice . '"', $vehicleFormHtml);
        }
        $this->assertMatchesRegularExpression(
            '/name="status_kps" value="&gt;30 hari keterlambatan"[^>]*checked/',
            $vehicleFormHtml
        );
        preg_match_all(
            '/<input type="radio" name="status_blue" value="([^"]*)"/',
            $vehicleFormHtml,
            $statusBlueValues
        );
        $this->assertSame([
            'Tidak Ada',
            '&gt;30 hari keterlambatan',
            '&gt;15 hari keterlambatan',
            '0 hari keterlambatan',
        ], $statusBlueValues[1]);
        $this->assertMatchesRegularExpression(
            '/name="status_blue" value="0 hari keterlambatan"[^>]*checked/',
            $vehicleFormHtml
        );
        preg_match(
            '/<label class="mb-3"><b>Pemeliharaan\\/ Service \\(dalam 1 Tahun\\)<\\/b><\\/label>(.*?)<span class="text-danger">/s',
            $vehicleFormHtml,
            $serviceForm
        );
        $this->assertNotEmpty($serviceForm);
        $this->assertStringNotContainsString('Belum Diisi', $serviceForm[1]);
        preg_match_all('/<input type="radio" name="jenis_kendaraan" value="([^"]*)"/', $vehicleFormHtml, $jenisKendaraanValues);
        $this->assertSame(['2.5', '0.5', '1', '1.5', '2.5'], $jenisKendaraanValues[1]);
        $this->assertMatchesRegularExpression('/name="jenis_kendaraan" value="1.5"[^>]*checked/', $vehicleFormHtml);
        preg_match_all('/<input type="radio" name="umur_kendaraan" value="([^"]*)"/', $vehicleFormHtml, $umurKendaraanValues);
        $this->assertSame(['3.5', '0', '1.5', '2.5', '3.5'], $umurKendaraanValues[1]);
        $this->assertMatchesRegularExpression('/name="umur_kendaraan" value="2.5"[^>]*checked/', $vehicleFormHtml);
        preg_match_all('/<input type="radio" name="trayek" value="([^"]*)"/', $vehicleFormHtml, $trayekValues);
        $this->assertSame(['4', '1', '2.5', '4'], $trayekValues[1]);
        preg_match_all('/<input type="radio" name="jarak_tempuh" value="([^"]*)"/', $vehicleFormHtml, $jarakTempuhValues);
        $this->assertSame(['1', '1.5', '2', '2.5', '3', '3.5', '4'], $jarakTempuhValues[1]);
        preg_match_all('/<input type="radio" name="service" value="([^"]*)"/', $serviceForm[1], $serviceValues);
        $this->assertSame(['4', '0', '1', '2', '3', '3.5', '4'], $serviceValues[1]);
        foreach (['jenis_kendaraan', 'trayek', 'jarak_tempuh'] as $name) {
            $this->assertMatchesRegularExpression(
                '/type="radio" name="' . $name . '"/',
                $vehicleFormHtml
            );
        }
        foreach ([
            ['id' => 'service_tidak_pernah', 'value' => '4', 'label' => 'Tidak Pernah'],
            ['id' => 'service_12x', 'value' => '0', 'label' => '12x'],
            ['id' => 'service_9x', 'value' => '1', 'label' => '9x'],
            ['id' => 'service_6x', 'value' => '2', 'label' => '6x'],
            ['id' => 'service_3x', 'value' => '3', 'label' => '3x'],
            ['id' => 'service_1x', 'value' => '3.5', 'label' => '1x'],
            ['id' => 'service_lainnya', 'value' => '4', 'label' => 'Lainnya'],
        ] as $choice) {
            $this->assertMatchesRegularExpression(
                '/name="service" value="' . $choice['value'] . '" id="' . $choice['id'] . '"[^>]*>.*?<label[^>]*for="' . $choice['id'] . '"[^>]*>' . preg_quote($choice['label'], '/') . '<\\/label>/',
                $serviceForm[1]
            );
        }
        $this->assertMatchesRegularExpression('/name="service" value="4" id="service_lainnya"[^>]*checked/', $serviceForm[1]);

        $this->post(route('pengemudi.store'), [
            'kendaraan_id' => $kendaraan->id,
            'nama_pengemudi' => 'Pengemudi Uji',
            'sim' => ['4'],
            'pendidikan' => ['SMA'],
            'pelatihan' => ['2'],
            'sk_jiwa_rohani' => ['1.5'],
        ])->assertRedirect(route('pengemudi.index'));

        $pengemudi = DB::table('pengemudis')->first();
        $this->assertSame(4, (int) $pengemudi->sim);
        $this->assertSame(1.0, (float) $pengemudi->pendidikan);
        $this->assertSame('SMA', $pengemudi->pendidikan_label);
        $this->assertSame(2, (int) $pengemudi->pelatihan);
        $this->assertSame(1.5, (float) $pengemudi->sk_jiwa_rohani);

        $editResponse = $this->get(route('pengemudi.edit', $pengemudi->id))->assertOk();
        $html = preg_replace('/\s+/', ' ', $editResponse->getContent());
        $this->assertMatchesRegularExpression('/type="radio" name="sim\\[\\]"[^>]*value="4"[^>]*checked/', $html);
        preg_match_all('/<input type="radio" name="pendidikan\\[\\]" value="([^"]*)"/', $html, $pendidikanValues);
        $this->assertSame(['Tidak Ada', 'SD', 'SMP', 'SMA', 'Sarjana'], $pendidikanValues[1]);
        $this->assertMatchesRegularExpression('/type="radio" name="pendidikan\\[\\]"[^>]*value="SMA"[^>]*checked/', $html);
        $this->assertStringNotContainsString('Lainnya', $html);
        preg_match_all('/<input type="radio" name="pelatihan\\[\\]" value="([^"]*)"/', $html, $pelatihanValues);
        $this->assertSame(['3', '2', '1', '0'], $pelatihanValues[1]);
        $this->assertMatchesRegularExpression('/type="radio" name="pelatihan\\[\\]"[^>]*value="2"[^>]*checked/', $html);
        preg_match_all('/<input type="radio" name="sk_jiwa_rohani\\[\\]" value="([^"]*)"/', $html, $suratValues);
        $this->assertSame(['3', '1.5', '0'], $suratValues[1]);
        $this->assertMatchesRegularExpression('/type="radio" name="sk_jiwa_rohani\\[\\]"[^>]*value="1.5"[^>]*checked/', $html);

        $this->post(route('inspeksi.store'), [
            'kendaraan_id' => $kendaraan->id,
            'sanksi_label' => 'Tilang dan Dilarang Operasional',
            'inspeksi_label' => '< Jadwal Keberangkatan/ Kedatangan',
            'temuan' => 'Pelanggaran Berat',
        ])->assertRedirect(route('inspeksi.index'));

        $this->assertDatabaseHas('inspeksis', [
            'perusahaan_id' => $perusahaanId,
            'kendaraan_id' => $kendaraan->id,
            'pengemudi_id' => $pengemudi->id,
            'sanksi' => 10.5,
            'sanksi_label' => 'Tilang dan Dilarang Operasional',
            'temuan_score' => 7.5,
            'inspeksi' => 1,
            'inspeksi_label' => '< Jadwal Keberangkatan/ Kedatangan',
        ]);

        $inspection = DB::table('inspeksis')->first();
        $inspectionEdit = $this->get(route('inspeksi.edit', $inspection->id))->assertOk();
        $inspectionFormHtml = preg_replace('/\s+/', ' ', $inspectionEdit->getContent());
        $this->assertStringContainsString('-- Pilih Kendaraan --', $inspectionFormHtml);
        $this->assertStringContainsString('name="kendaraan_id" id="kendaraan_id"', $inspectionFormHtml);
        $this->assertStringContainsString('B 1234 CD - Perusahaan Uji', $inspectionFormHtml);
        $this->assertStringNotContainsString('kecelakaan_id', $inspectionFormHtml);
        $this->assertLessThan(
            strpos($inspectionFormHtml, '<b>Sanksi</b>'),
            strpos($inspectionFormHtml, '<b>Intensitas Inspeksi Internal</b>')
        );
        $this->assertStringContainsString('&gt; Jadwal Keberangkatan/ Kedatangan', $inspectionFormHtml);
        $this->assertStringContainsString('Setiap Keberangkatan/ Kedatangan', $inspectionFormHtml);
        $this->assertStringContainsString('Unsur Temuan', $inspectionFormHtml);
        $this->assertStringContainsString('Pelanggaran Berat', $inspectionFormHtml);
        $this->assertStringNotContainsString('(7,5 poin)', $inspectionFormHtml);
        $this->assertStringContainsString('Tilang dan Dilarang Operasional', $inspectionFormHtml);

        $company = (new NilaiPerusahaanHorizontalBarChart(app(LarapexChart::class)))
            ->build()['companies']
            ->firstWhere('name', 'Perusahaan Uji');

        $this->assertSame(4.0, $company['scores']['service']);
        $this->assertSame(1.0, $company['scores']['inspeksi']);
        $this->assertSame(10.0, $company['scores']['status_kps']);
        $this->assertSame(0.0, $company['scores']['status_blue']);
        $this->assertSame(4.0, $company['scores']['sim']);
        $this->assertSame(2.0, $company['scores']['pelatihan']);
        $this->assertSame(0.0, $company['scores']['peran_dalam_kejadian']);
        $this->assertSame(10.5, $company['scores']['sanksi']);
        $this->assertSame(7.5, $company['scores']['temuan']);

        $dashboard = $this->get(route('operator.beranda'));
        $dashboard->assertOk();
        $html = preg_replace('/\s+/', ' ', $dashboard->getContent());
        $this->assertMatchesRegularExpression('/class="alert alert-secondary mb-0 total-count-alert">.*?Total Seluruh Perusahaan/', $html);
        $this->assertMatchesRegularExpression('/class="alert alert-success mb-0 total-kendaraan-alert total-count-alert">.*?Total Seluruh Kendaraan/', $html);
        $this->assertMatchesRegularExpression('/class="alert alert-secondary mb-0 total-ranking-alert w-100 h-100">.*?Total Tertinggi/', $html);
        $this->assertMatchesRegularExpression('/class="alert alert-success mb-0 total-ranking-alert w-100 h-100">.*?Total Terendah/', $html);
        $companyRowStart = strpos($html, '<td>Perusahaan Uji</td>');
        $this->assertNotFalse($companyRowStart);
        $companyRowEnd = strpos($html, '</tr>', $companyRowStart);
        $this->assertNotFalse($companyRowEnd);
        preg_match_all(
            '/<td class="text-center[^"]*">([^<]+)<\/td>/',
            substr($html, $companyRowStart, $companyRowEnd - $companyRowStart),
            $companyRowScores
        );
        $this->assertSame([
            '0', '0', '2,5', '3,5', '4', '10', '0', '4', '4', '4', '1', '2',
            '1,5', '7,5', '1', '10,5', '0', '0', '0', '0', '0', '0', '0', '5',
            '51%', 'Cukup Baik',
        ], $companyRowScores[1]);

        $this->put(route('perusahaan.update', $perusahaanId), [
            'nama_perusahaan' => 'Perusahaan Uji',
            'no_izin_penyelenggara' => '   ',
            'status_smkpau_perusahaan' => '2',
        ])->assertRedirect(route('perusahaan.index'));
        $this->assertDatabaseHas('perusahaans', [
            'id' => $perusahaanId,
            'no_izin_penyelenggara' => null,
            'status_smkpau_perusahaan' => 2,
        ]);
    }
}
