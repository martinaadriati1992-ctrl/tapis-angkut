<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('inspeksis')
            ->whereNotNull('sanksi')
            ->whereNotIn('sanksi', [0, 10, 15])
            ->exists()) {
            throw new RuntimeException('Nilai sanksi lama tidak dikenal; migrasi dihentikan agar skor tidak berubah diam-diam.');
        }

        Schema::table('inspeksis', function (Blueprint $table) {
            $table->string('sanksi_label')->nullable()->after('sanksi');
        });

        Schema::table('inspeksis', function (Blueprint $table) {
            $table->decimal('sanksi', 3, 1)->nullable()->change();
        });

        DB::table('inspeksis')->update([
            'sanksi_label' => DB::raw("CASE sanksi
                WHEN 15 THEN 'Dilarang Operasional'
                WHEN 10 THEN 'Peringatan/ Tilang'
                WHEN 0 THEN 'Diizinkan Operasional'
                ELSE NULL
            END"),
        ]);

        DB::table('inspeksis')->update([
            'sanksi' => DB::raw("CASE sanksi
                WHEN 15 THEN 7.5
                WHEN 10 THEN 5
                WHEN 0 THEN 0
                ELSE NULL
            END"),
        ]);
    }

    public function down(): void
    {
        DB::table('inspeksis')->update([
            'sanksi' => DB::raw("CASE sanksi_label
                WHEN 'Tilang dan Dilarang Operasional' THEN 15
                WHEN 'Dilarang Operasional' THEN 15
                WHEN 'Peringatan/ Tilang' THEN 10
                WHEN 'Diizinkan Operasional' THEN 0
                ELSE NULL
            END"),
        ]);

        Schema::table('inspeksis', function (Blueprint $table) {
            $table->unsignedSmallInteger('sanksi')->nullable()->change();
            $table->dropColumn('sanksi_label');
        });
    }
};
