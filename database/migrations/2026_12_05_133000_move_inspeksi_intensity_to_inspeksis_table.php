<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $hasUnlinkedVehicleInspection = DB::table('kendaraans as k')
            ->where(function ($query) {
                $query->whereNotNull('k.inspeksi')
                    ->orWhereNotNull('k.inspeksi_label');
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('inspeksis as i')
                    ->whereColumn('i.kendaraan_id', 'k.id');
            })
            ->exists();

        if ($hasUnlinkedVehicleInspection) {
            throw new RuntimeException(
                'Intensitas inspeksi kendaraan tidak dapat dipindahkan: ada kendaraan yang belum memiliki data Inspeksi terkait.'
            );
        }

        $hasUnknownScore = DB::table('kendaraans')
            ->whereNotNull('inspeksi')
            ->whereNotIn('inspeksi', [0, 3, 5])
            ->exists();

        if ($hasUnknownScore) {
            throw new RuntimeException(
                'Nilai inspeksi kendaraan lama tidak dikenal; migrasi dihentikan agar skor tidak berubah diam-diam.'
            );
        }

        if (! Schema::hasColumn('inspeksis', 'inspeksi')) {
            Schema::table('inspeksis', function (Blueprint $table) {
                $table->unsignedSmallInteger('inspeksi')->nullable()->after('temuan');
            });
        }

        if (! Schema::hasColumn('inspeksis', 'inspeksi_label')) {
            Schema::table('inspeksis', function (Blueprint $table) {
                $table->string('inspeksi_label', 100)->nullable()->after('inspeksi');
            });
        }

        $vehicleHasIntensity = function ($query) {
            $query->whereColumn('k.id', 'inspeksis.kendaraan_id')
                ->where(function ($intensityQuery) {
                    $intensityQuery->whereNotNull('k.inspeksi')
                        ->orWhereNotNull('k.inspeksi_label');
                });
        };

        DB::table('inspeksis')
            ->whereExists(function ($query) use ($vehicleHasIntensity) {
                $query->select(DB::raw(1))
                    ->from('kendaraans as k')
                    ->where($vehicleHasIntensity);
            })
            ->update([
                'inspeksi' => DB::raw("(SELECT CASE
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) IN ('tidak pernah', 'tidak pernah inspeksi') THEN 2
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) IN ('setiap keberangkatan', 'setiap kedatangan', 'diatas jadwal', 'di atas jadwal') THEN 1
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) IN ('setiap keberangkatan dan kedatangan', 'setiap keberangkatan/ kedatangan') THEN 0
                    WHEN k.inspeksi = 5 THEN 2
                    WHEN k.inspeksi = 3 THEN 1
                    WHEN k.inspeksi = 0 THEN 0
                    ELSE NULL
                END FROM kendaraans as k WHERE k.id = inspeksis.kendaraan_id)"),
                'inspeksi_label' => DB::raw("(SELECT CASE
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) IN ('tidak pernah', 'tidak pernah inspeksi') THEN 'Tidak Pernah Inspeksi'
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) = 'setiap kedatangan' THEN '> Jadwal Keberangkatan/ Kedatangan'
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) IN ('setiap keberangkatan dan kedatangan', 'setiap keberangkatan/ kedatangan') THEN 'Setiap Keberangkatan/ Kedatangan'
                    WHEN LOWER(TRIM(COALESCE(k.inspeksi_label, ''))) IN ('setiap keberangkatan', 'diatas jadwal', 'di atas jadwal') THEN '< Jadwal Keberangkatan/ Kedatangan'
                    WHEN k.inspeksi = 5 THEN 'Tidak Pernah Inspeksi'
                    WHEN k.inspeksi = 3 THEN '< Jadwal Keberangkatan/ Kedatangan'
                    WHEN k.inspeksi = 0 THEN 'Setiap Keberangkatan/ Kedatangan'
                    ELSE NULL
                END FROM kendaraans as k WHERE k.id = inspeksis.kendaraan_id)"),
            ]);

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropColumn(['inspeksi', 'inspeksi_label']);
        });
    }

    public function down()
    {
        $hasConflictingIntensities = DB::table('inspeksis')
            ->select('kendaraan_id')
            ->whereNotNull('kendaraan_id')
            ->whereNotNull('inspeksi')
            ->groupBy('kendaraan_id')
            ->havingRaw('COUNT(DISTINCT inspeksi) > 1 OR COUNT(DISTINCT inspeksi_label) > 1')
            ->exists();

        if ($hasConflictingIntensities) {
            throw new RuntimeException(
                'Intensitas inspeksi tidak dapat dikembalikan ke kendaraan karena ada beberapa nilai berbeda pada kendaraan yang sama.'
            );
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->unsignedSmallInteger('inspeksi')->nullable();
            $table->string('inspeksi_label', 100)->nullable();
        });

        DB::table('kendaraans')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('inspeksis as i')
                    ->whereColumn('i.kendaraan_id', 'kendaraans.id')
                    ->whereNotNull('i.inspeksi');
            })
            ->update([
                'inspeksi' => DB::raw('(SELECT CASE i.inspeksi WHEN 2 THEN 5 WHEN 1 THEN 3 WHEN 0 THEN 0 ELSE NULL END
                    FROM inspeksis as i
                    WHERE i.kendaraan_id = kendaraans.id AND i.inspeksi IS NOT NULL
                    ORDER BY i.id LIMIT 1)'),
                'inspeksi_label' => DB::raw("(SELECT CASE
                    WHEN i.inspeksi_label = 'Tidak Pernah Inspeksi' THEN 'Tidak Pernah'
                    WHEN i.inspeksi_label = '< Jadwal Keberangkatan/ Kedatangan' THEN 'Setiap Keberangkatan'
                    WHEN i.inspeksi_label = '> Jadwal Keberangkatan/ Kedatangan' THEN 'Setiap Kedatangan'
                    WHEN i.inspeksi_label = 'Setiap Keberangkatan/ Kedatangan' THEN 'Setiap Keberangkatan dan Kedatangan'
                    ELSE NULL
                END
                    FROM inspeksis as i
                    WHERE i.kendaraan_id = kendaraans.id AND i.inspeksi IS NOT NULL
                    ORDER BY i.id LIMIT 1)"),
            ]);

        Schema::table('inspeksis', function (Blueprint $table) {
            $table->dropColumn(['inspeksi', 'inspeksi_label']);
        });
    }
};
