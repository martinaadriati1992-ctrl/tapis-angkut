<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('inspeksis', 'kecelakaan_id')) {
            Schema::table('inspeksis', function (Blueprint $table) {
                $table->dropIndex(['kecelakaan_id']);
                $table->dropColumn('kecelakaan_id');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasColumn('inspeksis', 'kecelakaan_id')) {
            Schema::table('inspeksis', function (Blueprint $table) {
                $table->integer('kecelakaan_id')->nullable()->index();
            });
        }
    }
};
