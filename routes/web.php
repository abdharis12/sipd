<?php

use App\Http\Controllers\AcuanBiayaController;
use App\Http\Controllers\AcuanTransportasiController;
use App\Http\Controllers\BiayabbmController;
use App\Http\Controllers\BiayapenginapanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SppdController;
use App\Http\Controllers\DasarController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PengikutController;
use App\Http\Controllers\CetaksppdController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DasarHukumController;
use App\Http\Controllers\DiperintahController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RincianBiayaController;
use App\Http\Controllers\RincianProvController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\UpdatePasswordController;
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

Route::middleware(['auth'])->group(function () {

    // dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // user profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('user.destroy');

    // user update Password
    Route::get('/edit-password', [UpdatePasswordController::class, 'edit'])->name('changepass');
    Route::put('/edit-password', [UpdatePasswordController::class, 'update']);

    // Route Master Kepegawaian
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('/golongan', GolonganController::class);
        Route::resource('/jabatan', JabatanController::class);
        Route::resource('/pegawai', PegawaiController::class);
        Route::resource('/divisi', DivisiController::class);
    });

    // Route Master Kegiatan
    Route::resource('/kegiatan', KegiatanController::class);

    // Route Master Rincian
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('/sppd.rincian_biaya', RincianBiayaController::class);
        Route::resource('/sppd.rincian_prov', RincianProvController::class);
        Route::resource('/acuan_biaya', AcuanBiayaController::class);
        Route::resource('/acuan_transportasi', AcuanTransportasiController::class);
        Route::resource('/bbm', BiayabbmController::class);
        Route::resource('/penginapan', BiayapenginapanController::class);

        // Route Lainnya
        Route::resource('/kota', KotaController::class);
    });

    // Route SPPD
    Route::resource('/sppd', SppdController::class);
    // Route Dasar yg terintegrasi dengan Route SPPD
    Route::resource('/sppd.dasar', DasarController::class);
    // Route Pengikut yg terintegrasi dengan Route SPPD
    Route::resource('/sppd.pengikut', PengikutController::class);
    // Route Diperintah yg terintegrasi dengan Route SPPD
    Route::resource('/sppd.diperintah', DiperintahController::class);
    // Route Dasar Hukum
    Route::resource('/dasar_hukum', DasarHukumController::class);

    // Route Cetak SPPD
    Route::resource('/cetak_surat', CetaksppdController::class)->only(['index']);
    Route::get('cetak_surat/spt/{sppd}', [CetaksppdController::class, 'cetak_spt'])->name('cetak_spt');
    Route::get('cetak_surat/sppd/{id}', [CetaksppdController::class, 'cetak_sppd'])->name('cetak_sppd');
    Route::get('cetak_surat/lampiran/{id}', [CetaksppdController::class, 'cetak_lampiran'])->name('cetak_lampiran');
    Route::get('cetak_surat/rincian/{id}', [CetaksppdController::class, 'cetak_rincian'])->name('cetak_rincian');
    Route::get('cetak_surat/rincian_prov/{id}', [CetaksppdController::class, 'cetak_rincianprov'])->name('cetak_rincianprov');

    // Route Laporan SPPD
    Route::get('/laporan', [LaporanController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/cari_laporan', [LaporanController::class, 'cari_laporan'])->name('cari_laporan');

    // Route Surat Masuk dan Surat Keluar
    Route::resource('/surat_masuk', SuratMasukController::class);
    Route::resource('/surat_keluar', SuratKeluarController::class);
});

Auth::routes();
