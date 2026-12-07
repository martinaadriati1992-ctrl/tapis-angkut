<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['perusahaans', 'kendaraans'] as $table) {
            $column = 'status_smkpau_perusahaan';

            DB::table($table)->where($column, 10)->update([$column => 20]);
            DB::table($table)->where($column, 0)->update([$column => 10]);
            DB::table($table)->where($column, 20)->update([$column => 0]);
        }
    }

    public function down(): void
    {
        foreach (['perusahaans', 'kendaraans'] as $table) {
            $column = 'status_smkpau_perusahaan';

            DB::table($table)->where($column, 0)->update([$column => 20]);
            DB::table($table)->where($column, 10)->update([$column => 0]);
            DB::table($table)->where($column, 20)->update([$column => 10]);
        }
    }
};
