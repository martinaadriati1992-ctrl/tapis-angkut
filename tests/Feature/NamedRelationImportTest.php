<?php

namespace Tests\Feature;

use App\Imports\InspeksiImport;
use App\Imports\PemeriksaanImport;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NamedRelationImportTest extends TestCase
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

        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id')->nullable();
            $table->string('plat_nomor')->nullable();
        });
        Schema::create('pengemudis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('perusahaan_id')->nullable();
            $table->string('nama_pengemudi')->nullable();
        });
        Schema::create('kecelakaans', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->string('lokasi')->nullable();
            $table->dateTime('waktu')->nullable();
        });
        Schema::create('inspeksis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->string('temuan')->nullable();
            $table->decimal('temuan_score', 2, 1)->nullable();
            $table->decimal('sanksi', 3, 1)->nullable();
            $table->string('sanksi_label')->nullable();
        });
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
            $table->integer('perusahaan_id')->nullable();
            $table->integer('pengemudi_id')->nullable();
            $table->integer('kecelakaan_id')->nullable();
            $table->integer('status_penutupan')->nullable();
            $table->string('catatan')->nullable();
        });
    }

    public function test_inspeksi_import_resolves_vehicle_and_latest_driver_without_accident(): void
    {
        $ids = $this->createAccidentRecords();
        $row = (new InspeksiImport())->prepareForValidation([
            'plat_nomor' => 'B 1234 CD',
            'temuan' => 'Lampu belakang rusak',
            'sanksi' => 'Peringatan/Tilang',
        ], 2);

        $inspection = (new InspeksiImport())->model($row);

        $this->assertSame((string) $ids['vehicle'], (string) $inspection->kendaraan_id);
        $this->assertSame((string) $ids['driver'], (string) $inspection->pengemudi_id);
        $this->assertArrayNotHasKey('kecelakaan_id', $inspection->getAttributes());
        $this->assertSame('5', (string) $inspection->sanksi);
        $this->assertSame('Peringatan/ Tilang', $inspection->sanksi_label);
    }

    public function test_pemeriksaan_import_resolves_accident_without_ids(): void
    {
        $ids = $this->createAccidentRecords();
        $row = (new PemeriksaanImport())->prepareForValidation([
            'plat_nomor' => 'B 1234 CD',
            'nama_pengemudi' => 'Pengemudi Uji',
            'lokasi_kecelakaan' => 'Jalan Merdeka',
            'waktu_kecelakaan' => '2026-03-04 05:06:07',
            'koreksi' => 'Sudah Terpenuhi',
            'verifikasi' => 'Sudah Sesuai',
        ], 2);

        $examination = (new PemeriksaanImport())->model($row);

        $this->assertSame((string) $ids['accident'], (string) $examination->kecelakaan_id);
        $this->assertSame((string) $ids['vehicle'], (string) $examination->kendaraan_id);
        $this->assertSame((string) $ids['driver'], (string) $examination->pengemudi_id);
        $this->assertArrayNotHasKey('inspeksi_id', $examination->getAttributes());
        $this->assertArrayNotHasKey('koreksi', $examination->getAttributes());
        $this->assertArrayNotHasKey('verifikasi', $examination->getAttributes());
    }

    public function test_pemeriksaan_import_resolves_vehicle_and_latest_driver_from_plate_only(): void
    {
        $ids = $this->createAccidentRecords();
        $latestDriverId = DB::table('pengemudis')->insertGetId([
            'kendaraan_id' => $ids['vehicle'],
            'perusahaan_id' => 1,
            'nama_pengemudi' => 'Pengemudi Terbaru',
        ]);
        $row = (new PemeriksaanImport())->prepareForValidation([
            'plat_nomor' => 'B 1234 CD',
        ], 2);

        $examination = (new PemeriksaanImport())->model($row);

        $this->assertSame((string) $ids['vehicle'], (string) $examination->kendaraan_id);
        $this->assertSame((string) $latestDriverId, (string) $examination->pengemudi_id);
        $this->assertNull($examination->kecelakaan_id);
    }

    public function test_pemeriksaan_import_allows_a_vehicle_without_a_driver(): void
    {
        $vehicleId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => 1,
            'plat_nomor' => 'B 9999 ZZ',
        ]);
        $row = (new PemeriksaanImport())->prepareForValidation([
            'plat_nomor' => 'B 9999 ZZ',
        ], 2);

        $examination = (new PemeriksaanImport())->model($row);

        $this->assertSame((string) $vehicleId, (string) $examination->kendaraan_id);
        $this->assertNull($examination->pengemudi_id);
    }

    public function test_inspeksi_and_pemeriksaan_imports_keep_independent_accident_relations(): void
    {
        $ids = $this->createAccidentRecords();
        $inspection = (new InspeksiImport())->model((new InspeksiImport())->prepareForValidation([
            'kendaraan_id' => $ids['vehicle'],
            'sanksi' => 'Diizinkan Operasional',
        ], 2));
        $examination = (new PemeriksaanImport())->model((new PemeriksaanImport())->prepareForValidation([
            'plat_nomor' => 'B 1234 CD',
            'pengemudi_id' => $ids['driver'],
            'kecelakaan_id' => $ids['accident'],
            'inspeksi_id' => 999,
        ], 2));

        $this->assertArrayNotHasKey('kecelakaan_id', $inspection->getAttributes());
        $this->assertSame((string) $ids['accident'], (string) $examination->kecelakaan_id);
        $this->assertArrayNotHasKey('inspeksi_id', $examination->getAttributes());
    }

    private function createAccidentRecords(): array
    {
        $vehicleId = DB::table('kendaraans')->insertGetId([
            'perusahaan_id' => 1,
            'plat_nomor' => 'B 1234 CD',
        ]);
        $driverId = DB::table('pengemudis')->insertGetId([
            'kendaraan_id' => $vehicleId,
            'perusahaan_id' => 1,
            'nama_pengemudi' => 'Pengemudi Uji',
        ]);
        $accidentId = DB::table('kecelakaans')->insertGetId([
            'kendaraan_id' => $vehicleId,
            'pengemudi_id' => $driverId,
            'lokasi' => 'Jalan Merdeka',
            'waktu' => '2026-03-04 05:06:07',
        ]);

        return [
            'vehicle' => $vehicleId,
            'driver' => $driverId,
            'accident' => $accidentId,
        ];
    }
}
