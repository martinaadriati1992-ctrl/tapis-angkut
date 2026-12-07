<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class PemeriksaanStatusResikoTest extends TestCase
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
            $table->string('nama_perusahaan')->nullable();
        });
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->string('nama_perusahaan')->nullable();
            $table->string('plat_nomor')->nullable();
            $table->timestamps();
        });
        Schema::create('pengemudis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('perusahaan_id')->nullable();
            $table->string('nama_pengemudi')->nullable();
            $table->timestamps();
        });
        Schema::create('inspeksis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->string('sanksi_label')->nullable();
            $table->timestamps();
        });
        Schema::create('kecelakaans', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->string('lokasi')->nullable();
            $table->dateTime('waktu')->nullable();
            $table->timestamps();
        });
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->integer('kecelakaan_id')->nullable();
            $table->decimal('status_penutupan', 3, 1)->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function test_all_status_penutupan_scores_are_saved(): void
    {
        $now = now();
        $perusahaanId = DB::table('perusahaans')->insertGetId([
            'nama_perusahaan' => 'Perusahaan Uji',
        ]);
        $kendaraanId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => $perusahaanId,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 1234 CD',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $pengemudiId = DB::table('pengemudis')->insertGetId([
            'kendaraan_id' => $kendaraanId,
            'perusahaan_id' => $perusahaanId,
            'nama_pengemudi' => 'Pengemudi Uji',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        foreach ([0.0, 2.5, 5.0] as $nilaiPenutupan) {
            $this->post(route('pemeriksaan.store'), [
                'pengemudi_id' => $pengemudiId,
                'status_penutupan' => [(string) $nilaiPenutupan],
            ])->assertRedirect(route('pemeriksaan.index'));

            $this->assertDatabaseHas('pemeriksaans', [
                'pengemudi_id' => $pengemudiId,
                'status_penutupan' => $nilaiPenutupan,
            ]);
        }
    }

    public function test_empty_accident_and_status_defaults_to_the_highest_closure_score(): void
    {
        $perusahaanId = DB::table('perusahaans')->insertGetId([
            'nama_perusahaan' => 'Perusahaan Uji',
        ]);
        $kendaraanId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => $perusahaanId,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 1234 CD',
        ]);
        $pengemudiId = DB::table('pengemudis')->insertGetId([
            'kendaraan_id' => $kendaraanId,
            'perusahaan_id' => $perusahaanId,
            'nama_pengemudi' => 'Pengemudi Uji',
        ]);

        $this->post(route('pemeriksaan.store'), [
            'pengemudi_id' => $pengemudiId,
            'status_penutupan' => ['0'],
        ])->assertRedirect(route('pemeriksaan.index'));

        $this->assertDatabaseHas('pemeriksaans', [
            'perusahaan_id' => $perusahaanId,
            'kendaraan_id' => $kendaraanId,
            'pengemudi_id' => $pengemudiId,
            'kecelakaan_id' => null,
            'status_penutupan' => 0,
        ]);

        $this->post(route('pemeriksaan.store'), [
            'pengemudi_id' => $pengemudiId,
        ])->assertRedirect(route('pemeriksaan.index'));

        $this->assertDatabaseHas('pemeriksaans', [
            'perusahaan_id' => $perusahaanId,
            'kendaraan_id' => $kendaraanId,
            'pengemudi_id' => $pengemudiId,
            'kecelakaan_id' => null,
            'status_penutupan' => 5,
        ]);
    }

    public function test_status_penutupan_form_uses_new_labels_and_values(): void
    {
        $perusahaanId = DB::table('perusahaans')->insertGetId([
            'nama_perusahaan' => 'Perusahaan Uji',
        ]);
        $kendaraanId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => $perusahaanId,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 1234 CD',
        ]);
        DB::table('pengemudis')->insert([
            'kendaraan_id' => $kendaraanId,
            'perusahaan_id' => $perusahaanId,
            'nama_pengemudi' => 'Pengemudi Uji',
        ]);

        $html = preg_replace('/\s+/', ' ', $this->get(route('pemeriksaan.create'))->assertOk()->getContent());

        $this->assertMatchesRegularExpression(
            '/<select name="pengemudi_id"[^>]*required autofocus/',
            $html
        );
        $this->assertStringContainsString('data-plat-nomor="B 1234 CD"', $html);
        $this->assertStringContainsString('data-nama-pengemudi="Pengemudi Uji"', $html);
        $this->assertStringContainsString('data-nama-perusahaan="Perusahaan Uji"', $html);
        $this->assertMatchesRegularExpression(
            '/<input type="text" id="kendaraan_info_display"[^>]*disabled>/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/<label for="inspeksi_status_display"[^>]*><b>Inspeksi<\\/b><\\/label> <input type="text" id="inspeksi_status_display" class="form-control" value="" disabled>/',
            $html
        );
        $this->assertStringNotContainsString('Inspeksi (Opsional)', $html);
        $this->assertStringNotContainsString('name="inspeksi_id"', $html);
        $this->assertDoesNotMatchRegularExpression(
            '/type="radio" name="status_penutupan\\[\\]"[^>]*required/',
            $html
        );
        foreach ([
            '0.0' => 'Sudah Terpenuhi',
            '2.5' => 'Sudah Sebagian Terpenuhi',
            '5.0' => 'Belum Terpenuhi',
        ] as $value => $label) {
            $this->assertMatchesRegularExpression(
                '/type="radio" name="status_penutupan\\[\\]"[^>]*value="' . preg_quote($value, '/') . '"[^>]*>.*?<label[^>]*>' . preg_quote($label, '/') . '<\\/label>/',
                $html
            );
        }
        $this->assertStringNotContainsString('Pemenuhan Koreksi', $html);
        $this->assertStringNotContainsString('name="koreksi[]', $html);
        $this->assertStringNotContainsString('Verifikasi', $html);
        $this->assertStringNotContainsString('name="verifikasi[]', $html);
    }

    public function test_form_displays_inspection_status_or_latest_sanction_for_selected_vehicle(): void
    {
        $perusahaanId = DB::table('perusahaans')->insertGetId([
            'nama_perusahaan' => 'Perusahaan Uji',
        ]);
        $belumInspeksiId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => $perusahaanId,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 1234 CD',
        ]);
        $sudahInspeksiId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => $perusahaanId,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 5678 EF',
        ]);
        foreach ([
            [$belumInspeksiId, 'Pengemudi Belum Inspeksi'],
            [$sudahInspeksiId, 'Pengemudi Sudah Inspeksi'],
        ] as [$kendaraanId, $namaPengemudi]) {
            DB::table('pengemudis')->insert([
                'kendaraan_id' => $kendaraanId,
                'perusahaan_id' => $perusahaanId,
                'nama_pengemudi' => $namaPengemudi,
            ]);
        }
        DB::table('inspeksis')->insert([
            'kendaraan_id' => $sudahInspeksiId,
            'sanksi_label' => 'Peringatan/ Tilang',
        ]);
        DB::table('kecelakaans')->insert([
            'kendaraan_id' => $sudahInspeksiId,
            'lokasi' => 'Jalan Uji',
            'waktu' => '2026-12-01 08:30:00',
        ]);

        $html = preg_replace('/\s+/', ' ', $this->get(route('pemeriksaan.create'))->assertOk()->getContent());

        $this->assertStringContainsString('data-inspeksi-ada="0"', $html);
        $this->assertStringContainsString('data-inspeksi-ada="1"', $html);
        $this->assertStringContainsString('data-sanksi-label="Peringatan/ Tilang"', $html);
        $this->assertStringContainsString('data-kecelakaan-ada="0"', $html);
        $this->assertStringContainsString('data-kecelakaan-ada="1"', $html);
        $this->assertStringContainsString('data-lokasi-kejadian="Jalan Uji"', $html);
        $this->assertStringContainsString('data-waktu-kejadian="01-12-2026 08:30"', $html);
        $this->assertStringContainsString('Belum Disurvey (RAMPCHECK)', $html);
        $this->assertStringContainsString('<b>Sanksi</b>', $html);
        $this->assertStringContainsString('Tidak Ada Kecelakaan', $html);
        $this->assertStringContainsString('<b>Kecelakaan</b>', $html);
    }

    public function test_status_penutupan_score_migration_clears_legacy_values_and_can_be_reversed(): void
    {
        DB::table('pemeriksaans')->insert([
            ['status_penutupan' => 0],
            ['status_penutupan' => 16],
            ['status_penutupan' => 56],
            ['status_penutupan' => 76],
        ]);
        $migration = require database_path('migrations/2026_12_06_014500_update_pemeriksaan_status_penutupan_scores.php');

        $migration->up();

        $this->assertSame([null, null, null, null], DB::table('pemeriksaans')
            ->orderBy('id')
            ->pluck('status_penutupan')
            ->all());

        DB::table('pemeriksaans')->insert([
            ['status_penutupan' => 0],
            ['status_penutupan' => 2.5],
            ['status_penutupan' => 5],
        ]);
        $migration->down();

        $this->assertSame([0, 56, 76], DB::table('pemeriksaans')
            ->orderBy('id')
            ->whereNotNull('status_penutupan')
            ->pluck('status_penutupan')
            ->map(function ($score) {
                return (int) $score;
            })
            ->all());
    }

    public function test_correction_and_verification_columns_migration_can_be_reversed(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('koreksi')->nullable();
            $table->unsignedSmallInteger('verifikasi')->nullable();
        });
        $migration = require database_path('migrations/2026_12_06_014000_drop_koreksi_and_verifikasi_from_pemeriksaans_table.php');

        $migration->up();

        $this->assertFalse(Schema::hasColumn('pemeriksaans', 'koreksi'));
        $this->assertFalse(Schema::hasColumn('pemeriksaans', 'verifikasi'));

        $migration->down();

        $this->assertTrue(Schema::hasColumn('pemeriksaans', 'koreksi'));
        $this->assertTrue(Schema::hasColumn('pemeriksaans', 'verifikasi'));
    }

    public function test_inspection_relation_column_migration_can_be_reversed(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->integer('inspeksi_id')->nullable()->index();
        });
        $migration = require database_path('migrations/2026_12_06_015000_drop_inspeksi_id_from_pemeriksaans_table.php');

        $migration->up();

        $this->assertFalse(Schema::hasColumn('pemeriksaans', 'inspeksi_id'));

        $migration->down();

        $this->assertTrue(Schema::hasColumn('pemeriksaans', 'inspeksi_id'));
    }
}
