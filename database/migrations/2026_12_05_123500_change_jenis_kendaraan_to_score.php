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
            '0', '0.0', '0.5',
            '1', '1.0',
            '2', '2.0', '1.5',
            '2.5',
            'mini bus', 'minibus', 'medium bus', 'big bus',
            'tidak ada', 'lainnya',
            'minibus/truk 1.1', 'truk 1.1',
            'medium bus/truk 1.2', 'truk 1.2',
            'big bus/truk 11.2/truk 1.22', 'truk 11.2', 'truk 1.22',
        ];
        $unknownValues = DB::table('kendaraans')
            ->whereNotNull('jenis_kendaraan')
            ->whereRaw("TRIM(jenis_kendaraan) <> ''")
            ->whereRaw(
                'LOWER(TRIM(jenis_kendaraan)) NOT IN (' . implode(',', array_fill(0, count($knownValues), '?')) . ')',
                $knownValues
            )
            ->distinct()
            ->pluck('jenis_kendaraan');

        if ($unknownValues->isNotEmpty()) {
            throw new RuntimeException(
                'Jenis kendaraan tidak dikenal ditemukan: ' . $unknownValues->implode(', ')
            );
        }

        DB::table('kendaraans')
            ->where(function ($query) {
                $query->whereNull('jenis_kendaraan')
                    ->orWhereRaw("TRIM(jenis_kendaraan) = ''");
            })
            ->update(['jenis_kendaraan' => null]);

        $scoreMappings = [
            ['0.5', ['0', '0.0', '0.5', 'mini bus', 'minibus', 'minibus/truk 1.1', 'truk 1.1']],
            ['1.0', ['1', '1.0', 'medium bus', 'medium bus/truk 1.2', 'truk 1.2']],
            ['1.5', ['2', '2.0', '1.5', 'big bus', 'big bus/truk 11.2/truk 1.22', 'truk 11.2', 'truk 1.22']],
            ['2.5', ['2.5', 'tidak ada', 'lainnya']],
        ];

        foreach ($scoreMappings as [$score, $values]) {
            $placeholders = implode(',', array_fill(0, count($values), '?'));
            DB::table('kendaraans')
                ->whereRaw('LOWER(TRIM(jenis_kendaraan)) IN (' . $placeholders . ')', $values)
                ->update(['jenis_kendaraan' => $score]);
        }

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->decimal('jenis_kendaraan', 2, 1)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('jenis_kendaraan', 15)->nullable()->change();
        });
    }
};
