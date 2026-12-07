<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        DB::table('inspeksis')->update([
            'sanksi' => DB::raw("CASE
                WHEN sanksi IS NULL OR TRIM(sanksi) = '' THEN NULL
                WHEN LOWER(TRIM(sanksi)) = 'dilarang operasional' THEN 0
                WHEN LOWER(TRIM(sanksi)) = 'peringatan/tilang' THEN 10
                WHEN LOWER(TRIM(sanksi)) = 'diizinkan operasional' THEN 15
                ELSE 0
            END"),
        ]);

        Schema::table('inspeksis', function (Blueprint $table) {
            $table->unsignedSmallInteger('sanksi')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('inspeksis', function (Blueprint $table) {
            $table->string('sanksi')->nullable()->change();
        });

        DB::table('inspeksis')->update([
            'sanksi' => DB::raw("CASE
                WHEN sanksi = 0 THEN 'Dilarang Operasional'
                WHEN sanksi = 10 THEN 'Peringatan/Tilang'
                WHEN sanksi = 15 THEN 'Diizinkan Operasional'
                ELSE sanksi
            END"),
        ]);
    }
};
