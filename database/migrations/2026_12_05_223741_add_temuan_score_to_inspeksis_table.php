<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspeksis', function (Blueprint $table) {
            $table->decimal('temuan_score', 2, 1)->nullable()->after('temuan');
        });

        $temuanScores = [
            'Pelanggaran Berat' => 7.5,
            'Pelanggaran (2 Unsur) Administrasi dan Teknis Utama/ Administrasi dan Teknis Penunjang/ Teknis Utama dan Teknis Penunjang' => 5,
            'Pelanggaran (1 Unsur) Administrasi/ Teknis Utama/ Teknis Penunjang' => 2.5,
            'Tidak Ada Pelanggaran' => 0,
        ];

        foreach ($temuanScores as $label => $score) {
            DB::table('inspeksis')
                ->where('temuan', $label)
                ->update(['temuan_score' => $score]);
        }
    }

    public function down(): void
    {
        Schema::table('inspeksis', function (Blueprint $table) {
            $table->dropColumn('temuan_score');
        });
    }
};
