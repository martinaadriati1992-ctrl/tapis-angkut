<?php

namespace Tests\Feature;

use App\Models\Kecelakaan;
use App\Models\Kendaraan;
use App\Models\Pengemudi;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class KecelakaanFormTest extends TestCase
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
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan')->nullable();
        });
        DB::table('perusahaans')->insert([
            'id' => 12,
            'nama_perusahaan' => 'Perusahaan Uji',
        ]);
        Schema::create('kecelakaans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->string('lokasi')->nullable();
            $table->dateTime('waktu')->nullable();
            $table->string('peran_dalam_kejadian')->nullable();
            $table->unsignedSmallInteger('skor_peran_dalam_kejadian')->nullable();
            $table->decimal('kendaraan_terlibat', 4, 2)->nullable();
            $table->unsignedSmallInteger('status_meninggal_dunia')->nullable();
            $table->decimal('status_luka_berat', 3, 1)->nullable();
            $table->decimal('status_luka_ringan', 3, 2)->nullable();
            $table->string('tingkat_kerusakan_kendaraan')->nullable();
            $table->decimal('skor_tingkat_kerusakan_kendaraan', 4, 2)->nullable();
            $table->decimal('waktu_penyelesaian_kecelakaan', 4, 2)->nullable();
            $table->timestamps();
        });
    }

    public function test_accident_scores_are_saved_and_selected_again_on_edit(): void
    {
        $kendaraan = Kendaraan::create([
            'perusahaan_id' => 12,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 1234 CD',
        ]);
        $pengemudi = Pengemudi::create([
            'kendaraan_id' => $kendaraan->id,
            'perusahaan_id' => $kendaraan->perusahaan_id,
            'nama_pengemudi' => 'Pengemudi Uji',
        ]);
        $data = [
            'pengemudi_id' => $pengemudi->id,
            'kendaraan_terlibat' => '0.00',
            'status_meninggal_dunia' => '0',
            'status_luka_berat' => '0.0',
            'status_luka_ringan' => '0.00',
            'tingkat_kerusakan_kendaraan' => 'Tidak Ada',
            'waktu_penyelesaian_kecelakaan' => '0.00',
        ];

        $createResponse = $this->get(route('kecelakaan.create'))->assertOk();
        $createHtml = preg_replace('/\s+/', ' ', $createResponse->getContent());
        foreach ([
            'peran_dalam_kejadian',
            'kendaraan_terlibat',
            'status_meninggal_dunia',
            'status_luka_berat',
            'status_luka_ringan',
            'tingkat_kerusakan_kendaraan',
            'waktu_penyelesaian_kecelakaan',
        ] as $field) {
            $this->assertDoesNotMatchRegularExpression(
                '/<input[^>]*type="radio"[^>]*name="' . $field . '"[^>]*checked/',
                $createHtml
            );
        }

        $this->post(route('kecelakaan.store'), $data)->assertRedirect(route('kecelakaan.index'));

        $kecelakaan = Kecelakaan::firstOrFail();
        $this->assertSame($kendaraan->id, $kecelakaan->kendaraan_id);
        $this->assertSame('0.00', $kecelakaan->kendaraan_terlibat);
        $this->assertSame(0, $kecelakaan->status_meninggal_dunia);
        $this->assertSame('0.0', $kecelakaan->status_luka_berat);
        $this->assertSame('0.00', $kecelakaan->status_luka_ringan);
        $this->assertSame('0.00', $kecelakaan->waktu_penyelesaian_kecelakaan);
        $this->assertSame('Tidak Ada', $kecelakaan->peran_dalam_kejadian);
        $this->assertSame(0, $kecelakaan->skor_peran_dalam_kejadian);
        $this->assertSame('0.00', $kecelakaan->skor_tingkat_kerusakan_kendaraan);

        $updatedData = array_merge($data, [
            'peran_dalam_kejadian' => 'Sebagai Korban',
            'kendaraan_terlibat' => '0.30',
            'status_meninggal_dunia' => '3',
            'status_luka_berat' => '1.5',
            'status_luka_ringan' => '0.75',
            'tingkat_kerusakan_kendaraan' => 'Chasis Retak/ Patah',
            'waktu_penyelesaian_kecelakaan' => '2.25',
        ]);
        $this->put(route('kecelakaan.update', $kecelakaan), $updatedData)
            ->assertRedirect(route('kecelakaan.index'));
        $this->assertDatabaseHas('kecelakaans', [
            'id' => $kecelakaan->id,
            'peran_dalam_kejadian' => 'Sebagai Korban',
            'skor_peran_dalam_kejadian' => 0,
        ]);

        $updatedData['peran_dalam_kejadian'] = 'Sebagai Penyebab Kecelakaan';
        $this->put(route('kecelakaan.update', $kecelakaan), $updatedData)
            ->assertRedirect(route('kecelakaan.index'));

        $this->assertDatabaseHas('kecelakaans', [
            'id' => $kecelakaan->id,
            'peran_dalam_kejadian' => 'Sebagai Penyebab Kecelakaan',
            'skor_peran_dalam_kejadian' => 3,
            'kendaraan_terlibat' => '0.30',
            'status_meninggal_dunia' => 3,
            'status_luka_berat' => '1.5',
            'status_luka_ringan' => '0.75',
            'tingkat_kerusakan_kendaraan' => 'Chasis Retak/ Patah',
            'skor_tingkat_kerusakan_kendaraan' => '1.20',
            'waktu_penyelesaian_kecelakaan' => '2.25',
        ]);

        $showResponse = $this->get(route('kecelakaan.show', $kecelakaan));
        $showResponse->assertOk();
        $showHtml = preg_replace('/\s+/', ' ', $showResponse->getContent());
        $this->assertStringContainsString('Sebagai Penyebab Kecelakaan', $showHtml);
        $this->assertStringContainsString('STATUS MENINGGAL DUNIA', $showHtml);
        $this->assertStringContainsString('STATUS LUKA BERAT', $showHtml);
        $this->assertStringContainsString('STATUS LUKA RINGAN', $showHtml);
        $this->assertStringContainsString('WAKTU PENYELESAIAN KECELAKAAN', $showHtml);
        $this->assertStringContainsString('Lainnya', $showHtml);
        $this->assertStringNotContainsString('BATAS WAKTU', $showHtml);
        $this->assertStringContainsString('>7 korban', $showHtml);
        $this->assertStringNotContainsString('Korban', $showHtml);
        $this->assertStringNotContainsString('Jenis Luka Berat', $showHtml);
        $this->assertStringNotContainsString('Jumlah Luka Berat', $showHtml);
        $this->assertStringNotContainsString('Jenis Luka Ringan', $showHtml);
        $this->assertStringNotContainsString('Jumlah Luka Ringan', $showHtml);

        $editResponse = $this->get(route('kecelakaan.edit', $kecelakaan));
        $editResponse->assertOk();
        $html = preg_replace('/\s+/', ' ', $editResponse->getContent());
        $this->assertStringContainsString('Pengemudi Uji - B 1234 CD - Perusahaan Uji', $html);
        $this->assertStringNotContainsString('id="kendaraan_id"', $html);
        $this->assertMatchesRegularExpression(
            '/name="peran_dalam_kejadian"[^>]*value="Sebagai Penyebab Kecelakaan"[^>]*data-score="3"[^>]*checked/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="peran_dalam_kejadian"[^>]*value="Sebagai Korban"[^>]*data-score="0"/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="peran_dalam_kejadian"[^>]*value="Tidak Ada"[^>]*data-score="0"/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="kendaraan_terlibat"[^>]*value="0.30"[^>]*checked.*?<label[^>]*>Tunggal\\/ Kelalaian Sendiri<\\/label>/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="status_meninggal_dunia"[^>]*value="3"[^>]*checked.*?<label[^>]*>&gt;7 korban<\\/label>/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="status_luka_berat"[^>]*value="1\\.5"[^>]*checked.*?<label[^>]*>&gt;7 korban<\\/label>/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="status_luka_ringan"[^>]*value="0\\.75"[^>]*checked.*?<label[^>]*>&gt;7 korban<\\/label>/',
            $html
        );
        foreach ([
            '0' => 'Tidak Ada',
            '1' => '1 s.d 3 korban',
            '2' => '4 s.d 7 korban',
            '3' => '&gt;7 korban',
        ] as $score => $label) {
            $this->assertStringContainsString('value="' . $score . '"', $html);
            $this->assertStringContainsString($label, $html);
        }
        foreach ([
            '2.25' => 'Melibatkan &gt;6 Kendaraan Lain',
            '1.80' => 'Melibatkan s.d 5 Kendaraan Lain',
            '1.50' => 'Melibatkan 2 Kendaraan Lain',
            '1.20' => 'Melibatkan 1 Kendaraan Lain',
            '0.90' => 'Tunggal melibatkan Fasilitas Umum',
            '0.60' => 'Tunggal/ Kelalaian Kendaraan Lain',
            '0.30' => 'Tunggal/ Kelalaian Sendiri',
            '0.00' => 'Tidak Ada',
        ] as $score => $label) {
            $this->assertStringContainsString('value="' . $score . '"', $html);
            $this->assertStringContainsString($label, $html);
        }
        $this->assertMatchesRegularExpression(
            '/type="radio" name="tingkat_kerusakan_kendaraan"[^>]*value="Chasis Retak\\/ Patah"[^>]*data-score="1\\.20"[^>]*checked/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="waktu_penyelesaian_kecelakaan"[^>]*value="2\\.25"[^>]*checked.*?<label[^>]*>Lainnya<\\/label>/',
            $html
        );
        foreach ([
            'Tidak Ada' => '0.00',
            'Body Lecet/ Penyok' => '0.30',
            'Body Retak/ Patah' => '0.60',
            'Chasis Terdorong' => '0.90',
            'Chasis Retak/ Patah' => '1.20',
            'Kerusakan <30%' => '1.50',
            'Kerusakan <70%' => '1.80',
            'Rusak Berat' => '2.25',
        ] as $tingkatKerusakan => $skor) {
            $nilaiRadio = htmlspecialchars($tingkatKerusakan, ENT_QUOTES, 'UTF-8');
            $this->assertMatchesRegularExpression(
                '/name="tingkat_kerusakan_kendaraan"[^>]*value="' . preg_quote($nilaiRadio, '/') . '"[^>]*data-score="' . preg_quote($skor, '/') . '"/',
                $html
            );
        }
        foreach ([
            '0.00' => 'Tidak Ada',
            '0.30' => 'Selesai Ditempat',
            '0.60' => '&lt;7 Hari',
            '0.90' => '&lt;2 Minggu',
            '1.20' => '&lt;1 Bulan',
            '1.50' => '&lt;3 Bulan',
            '1.80' => '&lt;6 Bulan',
            '2.25' => 'Lainnya',
        ] as $score => $label) {
            $this->assertStringContainsString('value="' . $score . '"', $html);
            $this->assertStringContainsString($label, $html);
        }
    }

    public function test_empty_accident_answers_default_to_the_minimum_scores(): void
    {
        $kendaraan = Kendaraan::create([
            'perusahaan_id' => 12,
            'nama_perusahaan' => 'Perusahaan Uji',
            'plat_nomor' => 'B 1234 CD',
        ]);
        $pengemudi = Pengemudi::create([
            'kendaraan_id' => $kendaraan->id,
            'perusahaan_id' => $kendaraan->perusahaan_id,
            'nama_pengemudi' => 'Pengemudi Uji',
        ]);

        $this->post(route('kecelakaan.store'), [
            'pengemudi_id' => $pengemudi->id,
        ])->assertRedirect(route('kecelakaan.index'));

        $kecelakaan = Kecelakaan::firstOrFail();
        $this->assertSame('0.00', $kecelakaan->kendaraan_terlibat);
        $this->assertSame(0, $kecelakaan->status_meninggal_dunia);
        $this->assertSame('0.0', $kecelakaan->status_luka_berat);
        $this->assertSame('0.00', $kecelakaan->status_luka_ringan);
        $this->assertSame('Tidak Ada', $kecelakaan->peran_dalam_kejadian);
        $this->assertSame(0, $kecelakaan->skor_peran_dalam_kejadian);
        $this->assertSame('Tidak Ada', $kecelakaan->tingkat_kerusakan_kendaraan);
        $this->assertSame('0.00', $kecelakaan->skor_tingkat_kerusakan_kendaraan);
        $this->assertSame('0.00', $kecelakaan->waktu_penyelesaian_kecelakaan);
    }

    public function test_severe_injury_status_migration_adds_nullable_decimal_column_and_can_reverse(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->dropColumn('status_luka_berat');
        });
        $migration = require database_path('migrations/2026_12_06_011139_add_status_luka_berat_to_kecelakaans_table.php');

        $migration->up();

        $this->assertTrue(Schema::hasColumn('kecelakaans', 'status_luka_berat'));
        DB::table('kecelakaans')->insert([]);
        $this->assertNull(DB::table('kecelakaans')->value('status_luka_berat'));

        $migration->down();

        $this->assertFalse(Schema::hasColumn('kecelakaans', 'status_luka_berat'));
    }

    public function test_minor_injury_status_migration_adds_nullable_decimal_column_and_can_reverse(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->dropColumn('status_luka_ringan');
        });
        $migration = require database_path('migrations/2026_12_06_011444_add_status_luka_ringan_to_kecelakaans_table.php');

        $migration->up();

        $this->assertTrue(Schema::hasColumn('kecelakaans', 'status_luka_ringan'));
        DB::table('kecelakaans')->insert([]);
        $this->assertNull(DB::table('kecelakaans')->value('status_luka_ringan'));

        $migration->down();

        $this->assertFalse(Schema::hasColumn('kecelakaans', 'status_luka_ringan'));
    }

    public function test_vehicle_damage_score_migration_updates_categories_and_scores(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('skor_tingkat_kerusakan_kendaraan')->nullable()->change();
        });
        DB::table('kecelakaans')->insert([
            ['tingkat_kerusakan_kendaraan' => 'Tidak Ada', 'skor_tingkat_kerusakan_kendaraan' => 0],
            ['tingkat_kerusakan_kendaraan' => 'Body Lecet atau Penyok', 'skor_tingkat_kerusakan_kendaraan' => 6],
            ['tingkat_kerusakan_kendaraan' => 'Body Retak atau Patah', 'skor_tingkat_kerusakan_kendaraan' => 6],
            ['tingkat_kerusakan_kendaraan' => 'Chasis Terdorong', 'skor_tingkat_kerusakan_kendaraan' => 6],
            ['tingkat_kerusakan_kendaraan' => 'Chasis Retak/Patah', 'skor_tingkat_kerusakan_kendaraan' => 6],
            ['tingkat_kerusakan_kendaraan' => 'Kerusakan Body < 60%', 'skor_tingkat_kerusakan_kendaraan' => 6],
            ['tingkat_kerusakan_kendaraan' => 'Kerusakan Body > 70%', 'skor_tingkat_kerusakan_kendaraan' => 6],
            ['tingkat_kerusakan_kendaraan' => 'Rusak Parah', 'skor_tingkat_kerusakan_kendaraan' => 6],
        ]);
        $migration = require database_path('migrations/2026_12_06_012042_update_vehicle_damage_scores_on_kecelakaans_table.php');

        $migration->up();

        $this->assertDatabaseHas('kecelakaans', [
            'tingkat_kerusakan_kendaraan' => 'Tidak Ada',
            'skor_tingkat_kerusakan_kendaraan' => '0.00',
        ]);
        $this->assertDatabaseHas('kecelakaans', [
            'tingkat_kerusakan_kendaraan' => 'Body Lecet/ Penyok',
            'skor_tingkat_kerusakan_kendaraan' => '0.30',
        ]);
        $this->assertDatabaseHas('kecelakaans', [
            'tingkat_kerusakan_kendaraan' => 'Kerusakan <70%',
            'skor_tingkat_kerusakan_kendaraan' => '1.80',
        ]);
        $this->assertDatabaseHas('kecelakaans', [
            'tingkat_kerusakan_kendaraan' => 'Rusak Berat',
            'skor_tingkat_kerusakan_kendaraan' => '2.25',
        ]);

        $migration->down();
    }

    public function test_accident_resolution_migration_replaces_deadline_with_nullable_decimal_score(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->dropColumn('waktu_penyelesaian_kecelakaan');
            $table->dateTime('bts_waktu')->nullable();
        });
        $migration = require database_path('migrations/2026_12_06_013157_replace_bts_waktu_with_waktu_penyelesaian_kecelakaan_on_kecelakaans_table.php');

        $migration->up();

        $this->assertTrue(Schema::hasColumn('kecelakaans', 'waktu_penyelesaian_kecelakaan'));
        $this->assertFalse(Schema::hasColumn('kecelakaans', 'bts_waktu'));
        DB::table('kecelakaans')->insert([]);
        $this->assertNull(DB::table('kecelakaans')->value('waktu_penyelesaian_kecelakaan'));

        $migration->down();

        $this->assertFalse(Schema::hasColumn('kecelakaans', 'waktu_penyelesaian_kecelakaan'));
        $this->assertTrue(Schema::hasColumn('kecelakaans', 'bts_waktu'));
    }

    public function test_removed_accident_fields_migration_drops_columns_and_restores_schema_on_rollback(): void
    {
        Schema::table('kecelakaans', function (Blueprint $table) {
            $table->unsignedSmallInteger('korban')->nullable();
            $table->string('jenis_luka_berat')->nullable();
            $table->unsignedSmallInteger('skor_jenis_luka_berat')->nullable();
            $table->string('jml_luka_berat')->nullable();
            $table->string('jenis_luka_ringan')->nullable();
            $table->unsignedSmallInteger('skor_jenis_luka_ringan')->nullable();
            $table->string('jml_luka_ringan')->nullable();
        });
        $migration = require database_path('migrations/2026_12_06_005838_drop_accident_victim_and_injury_fields_from_kecelakaans_table.php');

        $migration->up();

        foreach ([
            'korban',
            'jenis_luka_berat',
            'skor_jenis_luka_berat',
            'jml_luka_berat',
            'jenis_luka_ringan',
            'skor_jenis_luka_ringan',
            'jml_luka_ringan',
        ] as $column) {
            $this->assertFalse(Schema::hasColumn('kecelakaans', $column));
        }

        $migration->down();

        foreach ([
            'korban',
            'jenis_luka_berat',
            'skor_jenis_luka_berat',
            'jml_luka_berat',
            'jenis_luka_ringan',
            'skor_jenis_luka_ringan',
            'jml_luka_ringan',
        ] as $column) {
            $this->assertTrue(Schema::hasColumn('kecelakaans', $column));
        }
    }

    public function test_vehicle_involvement_migration_reclassifies_existing_values_and_can_reverse(): void
    {
        DB::table('kecelakaans')->insert([
            ['kendaraan_terlibat' => 10],
            ['kendaraan_terlibat' => 8],
            ['kendaraan_terlibat' => 4],
            ['kendaraan_terlibat' => 0],
        ]);
        $migration = require database_path('migrations/2026_11_29_234500_reclassify_kendaraan_terlibat_scores.php');

        $migration->up();

        $this->assertSame([0, 4, 8, 10], DB::table('kecelakaans')->orderBy('id')->pluck('kendaraan_terlibat')->map(function ($score) {
            return (int) $score;
        })->all());

        $migration->down();

        $this->assertSame([10, 8, 4, 0], DB::table('kecelakaans')->orderBy('id')->pluck('kendaraan_terlibat')->map(function ($score) {
            return (int) $score;
        })->all());
    }

    public function test_vehicle_involvement_score_migration_converts_old_values_and_can_reverse(): void
    {
        DB::table('kecelakaans')->insert([
            ['kendaraan_terlibat' => 10],
            ['kendaraan_terlibat' => 8],
            ['kendaraan_terlibat' => 4],
            ['kendaraan_terlibat' => 0],
        ]);
        $migration = require database_path('migrations/2026_12_06_005257_update_kendaraan_terlibat_scoring_on_kecelakaans_table.php');

        $migration->up();

        $this->assertEquals([2.25, 1.5, 0.3, 0], DB::table('kecelakaans')->orderBy('id')->pluck('kendaraan_terlibat')->map(function ($score) {
            return (float) $score;
        })->all());

        $migration->down();

        $this->assertEquals([10, 8, 4, 0], DB::table('kecelakaans')->orderBy('id')->pluck('kendaraan_terlibat')->map(function ($score) {
            return (int) $score;
        })->all());
    }
}
