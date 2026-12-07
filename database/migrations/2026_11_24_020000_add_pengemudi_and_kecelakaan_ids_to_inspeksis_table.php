<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('inspeksis', function (Blueprint $table) {
            if (!Schema::hasColumn('inspeksis', 'pengemudi_id')) {
                $table->integer('pengemudi_id')->nullable();
            }

            if (!Schema::hasColumn('inspeksis', 'kecelakaan_id')) {
                $table->integer('kecelakaan_id')->nullable();
            }

            $table->index('pengemudi_id');
            $table->index('kecelakaan_id');
        });
    }

    public function down()
    {
        Schema::table('inspeksis', function (Blueprint $table) {
            $table->dropIndex(['pengemudi_id']);
            $table->dropIndex(['kecelakaan_id']);
            $table->dropColumn(['pengemudi_id', 'kecelakaan_id']);
        });
    }
};
