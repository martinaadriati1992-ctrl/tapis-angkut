<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'alamat_perusahaan',
        'nama_pemilik_perusahaan',
        'nohp_perusahaan',
        'email_perusahaan',
    ];

    public function up(): void
    {
        foreach ($this->columns as $column) {
            DB::table('perusahaans')
                ->whereRaw("TRIM({$column}) = ''")
                ->update([$column => null]);
        }

        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('alamat_perusahaan', 255)->nullable()->change();
            $table->string('nama_pemilik_perusahaan', 100)->nullable()->change();
            $table->string('nohp_perusahaan', 20)->nullable()->change();
            $table->string('email_perusahaan', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        foreach ($this->columns as $column) {
            DB::table('perusahaans')
                ->whereNull($column)
                ->update([$column => '']);
        }

        Schema::table('perusahaans', function (Blueprint $table) {
            $table->string('alamat_perusahaan', 255)->nullable(false)->change();
            $table->string('nama_pemilik_perusahaan', 100)->nullable(false)->change();
            $table->string('nohp_perusahaan', 20)->nullable(false)->change();
            $table->string('email_perusahaan', 50)->nullable(false)->change();
        });
    }
};
