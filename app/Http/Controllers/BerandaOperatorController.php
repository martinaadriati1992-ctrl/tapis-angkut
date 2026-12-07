<?php

namespace App\Http\Controllers;

use App\Charts\NilaiPerusahaanHorizontalBarChart;
use App\Models\Kendaraan;
use App\Support\DashboardCompanyPaginator;
use Illuminate\Http\Request;

class BerandaOperatorController extends Controller
{
    public function index(Request $request, NilaiPerusahaanHorizontalBarChart $nilaiPerusahaanHorizontalBarChart)
    {
        $nilaiPerusahaan = $nilaiPerusahaanHorizontalBarChart->build();
        $nilaiPerusahaanUrut = $nilaiPerusahaan['companies']->sortBy('total_percentage')->values();
        $totalSeluruhPerusahaan = $nilaiPerusahaan['companies']->count();
        $totalSeluruhKendaraan = Kendaraan::query()->count('id');

        return view('operator.beranda_index', [
            'nilaiPerusahaanChart' => $nilaiPerusahaan['chart'],
            'nilaiPerusahaan' => $nilaiPerusahaan['companies'],
            'nilaiPerusahaanTertinggi' => $nilaiPerusahaan['highest_company'],
            'nilaiPerusahaanTerendah' => $nilaiPerusahaan['lowest_company'],
            'nilaiPerusahaanPaginator' => DashboardCompanyPaginator::paginate($nilaiPerusahaanUrut, $request, 10),
            'totalSeluruhPerusahaan' => $totalSeluruhPerusahaan,
            'totalSeluruhKendaraan' => $totalSeluruhKendaraan,
        ]);
    }
}
