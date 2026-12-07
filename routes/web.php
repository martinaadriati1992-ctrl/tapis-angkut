<?php

use App\Charts\NilaiPerusahaanHorizontalBarChart;
use App\Http\Controllers\BerandaOperatorController;
use App\Http\Controllers\BerandaPerusahaanController;
use App\Http\Controllers\InspeksiController;
use App\Http\Controllers\InspeksiImportController;
use App\Http\Controllers\KecelakaanController;
use App\Http\Controllers\KecelakaanImportController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\KendaraanImportController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PemeriksaanImportController;
use App\Http\Controllers\PengemudiController;
use App\Http\Controllers\PengemudiImportController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\PerusahaanImportController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
use App\Models\Kendaraan;
use App\Support\DashboardCompanyPaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::prefix('operator')->middleware(['auth', 'auth.operator'])->group(function () {
    //ini route khusus operator
    Route::get('beranda', [BerandaOperatorController::class, 'index'])->name('operator.beranda');
    Route::resource('user', UserController::class);
    Route::resource('perusahaan', PerusahaanController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::get('kendaraan/{id}/foto', [KendaraanController::class, 'foto'])->name('kendaraan.foto');
    Route::resource('pengemudi', PengemudiController::class);
    Route::resource('kecelakaan', KecelakaanController::class);
    Route::resource('inspeksi', InspeksiController::class);
    Route::resource('pemeriksaan', PemeriksaanController::class);
    Route::resource('profil', ProfilController::class);
    Route::resource('kontak', KontakController::class);
    Route::post('perusahaanimport', PerusahaanImportController::class)->name('perusahaanimport.store');
    Route::post('kendaraanimport', KendaraanImportController::class)->name('kendaraanimport.store');
    Route::post('pengemudiimport', PengemudiImportController::class)->name('pengemudiimport.store');
    Route::post('kecelakaanimport', KecelakaanImportController::class)->name('kecelakaanimport.store');
    Route::post('inspeksiimport', InspeksiImportController::class)->name('inspeksiimport.store');
    Route::post('pemeriksaanimport', PemeriksaanImportController::class)->name('pemeriksaanimport.store');
    
});

Route::prefix('perusahaan')->middleware(['auth', 'auth.perusahaan'])->group(function () {
    //ini route khusus perusahaan
    Route::get('beranda', [BerandaPerusahaanController::class, 'index'])->name('perusahaan.beranda');
});

Route::prefix('admin')->middleware(['auth', 'auth.admin'])->group(function () {
    //ini route khusus admin
});

Route::get('logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

$dashboardViewData = function (NilaiPerusahaanHorizontalBarChart $nilaiPerusahaanHorizontalBarChart, Request $request) {
    $nilaiPerusahaan = $nilaiPerusahaanHorizontalBarChart->build();
    $nilaiPerusahaanUrut = $nilaiPerusahaan['companies']->sortBy('total_percentage')->values();

    return [
        'nilaiPerusahaanChart' => $nilaiPerusahaan['chart'],
        'nilaiPerusahaan' => $nilaiPerusahaan['companies'],
        'nilaiPerusahaanTertinggi' => $nilaiPerusahaan['highest_company'],
        'nilaiPerusahaanTerendah' => $nilaiPerusahaan['lowest_company'],
        'nilaiPerusahaanPaginator' => DashboardCompanyPaginator::paginate($nilaiPerusahaanUrut, $request, 10),
        'totalSeluruhPerusahaan' => $nilaiPerusahaan['companies']->count(),
        'totalSeluruhKendaraan' => Kendaraan::query()->count('id'),
    ];
};

Route::get('/', function (NilaiPerusahaanHorizontalBarChart $nilaiPerusahaanHorizontalBarChart, Request $request) use ($dashboardViewData) {
    return view('landing_page', $dashboardViewData($nilaiPerusahaanHorizontalBarChart, $request));
});

Route::get('/dashboard-publik', function (NilaiPerusahaanHorizontalBarChart $nilaiPerusahaanHorizontalBarChart, Request $request) use ($dashboardViewData) {
    return view('public_dashboard', $dashboardViewData($nilaiPerusahaanHorizontalBarChart, $request));
})->name('dashboard.public');

Route::get('/kontak-publik', [KontakController::class, 'index'])->name('kontak.public');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
