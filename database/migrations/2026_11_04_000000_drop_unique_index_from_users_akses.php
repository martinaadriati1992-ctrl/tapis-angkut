<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if ($this->hasUniqueAksesIndex()) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('akses');
            });
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql'
            && Schema::hasTable('users')
            && Schema::hasColumn('users', 'akses')
            && ! $this->hasUniqueAksesIndex()) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('akses', 'akses');
            });
        }
    }

    private function hasUniqueAksesIndex(): bool
    {
        if (DB::getDriverName() !== 'mysql'
            || ! Schema::hasTable('users')
            || ! Schema::hasColumn('users', 'akses')) {
            return false;
        }

        $indexes = DB::select(
            'SELECT COUNT(*) AS aggregate
             FROM information_schema.statistics
             WHERE table_schema = DATABASE()
               AND table_name = ?
               AND index_name = ?
               AND non_unique = 0',
            ['users', 'akses']
        );

        return (int) $indexes[0]->aggregate > 0;
    }
};
