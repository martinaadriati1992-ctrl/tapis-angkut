<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class InspeksiDefaultSanksiTest extends TestCase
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
            $table->timestamps();
        });
        Schema::create('pengemudis', function (Blueprint $table) {
            $table->id();
            $table->integer('kendaraan_id')->nullable();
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
    }

    public function test_empty_inspection_scores_default_to_the_highest_values(): void
    {
        $kendaraanId = DB::table('kendaraans')->insertGetId(['perusahaan_id' => 12]);
        $pengemudiId = DB::table('pengemudis')->insertGetId(['kendaraan_id' => $kendaraanId]);
        $this->post(route('inspeksi.store'), [
            'kendaraan_id' => $kendaraanId,
        ])->assertRedirect(route('inspeksi.index'));

        $this->assertDatabaseHas('inspeksis', [
            'kendaraan_id' => $kendaraanId,
            'pengemudi_id' => $pengemudiId,
            'temuan' => 'Pelanggaran Berat',
            'temuan_score' => 7.5,
            'inspeksi' => 2,
            'inspeksi_label' => 'Tidak Pernah Inspeksi',
            'sanksi' => 10.5,
            'sanksi_label' => 'Tilang dan Dilarang Operasional',
        ]);
    }
}
