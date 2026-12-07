<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $knownValues = [
            '0', '0.0', '1', '1.0', '2', '2.0', '2.5', '2.50', '4', '4.0',
            'akdp', 'akadp', 'akap',
            'dalam provinsi', 'dalam_provinsi',
            'luar provinsi', 'luar_provinsi',
            'tidak ada', 'lainnya',
        ];
        $unknownValues = DB::table('kendaraans')
            ->whereNotNull('trayek')
            ->whereRaw("TRIM(trayek) <> ''")
            ->whereRaw(
                'LOWER(TRIM(trayek)) NOT IN (' . implode(',', array_fill(0, count($knownValues), '?')) . ')',
                $knownValues
            )
            ->distinct()
            ->pluck('trayek');

        if ($unknownValues->isNotEmpty()) {
            throw new RuntimeException(
                'Nilai trayek tidak dikenal ditemukan: ' . $unknownValues->implode(', ')
            );
        }

        DB::table('kendaraans')
            ->where(function ($query) {
                $query->whereNull('trayek')
                    ->orWhereRaw("TRIM(trayek) = ''");
            })
            ->update(['trayek' => null]);

        $scoreMappings = [
            ['1.0', ['0', '0.0', 'akdp', 'akadp', 'dalam provinsi', 'dalam_provinsi']],
            ['2.5', ['1', '1.0', '2.5', '2.50', 'akap', 'luar provinsi', 'luar_provinsi']],
            ['4.0', ['2', '2.0', '4', '4.0', 'tidak ada', 'lainnya']],
        ];

        foreach ($scoreMappings as [$score, $values]) {
            $placeholders = implode(',', array_fill(0, count($values), '?'));
            DB::table('kendaraans')
                ->whereRaw('LOWER(TRIM(trayek)) IN (' . $placeholders . ')', $values)
                ->update(['trayek' => $score]);
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->decimal('trayek', 2, 1)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('kendaraans')
            ->whereRaw('LOWER(TRIM(trayek)) IN (?, ?)', ['1', '1.0'])
            ->update(['trayek' => '0']);
        DB::table('kendaraans')
            ->whereRaw('LOWER(TRIM(trayek)) IN (?, ?)', ['2.5', '2.50'])
            ->update(['trayek' => '1']);
        DB::table('kendaraans')
            ->whereRaw('LOWER(TRIM(trayek)) IN (?, ?, ?)', ['4', '4.0', '4.00'])
            ->update(['trayek' => '2']);

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('trayek', 25)->nullable()->change();
        });
    }
};
