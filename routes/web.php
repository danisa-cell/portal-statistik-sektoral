<?php

use App\Http\Controllers\AcuanRomantikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MetadataPengajuanController;
use App\Http\Controllers\OpdPembinaController;
use App\Http\Controllers\PeriodeTenggatController;
use Illuminate\Support\Facades\Route;

// Tamu / belum login -> halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Sudah login -> logout, beranda, data master, & modul metadata
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('beranda');
    });

    Route::get('/beranda', function () {
        return view('dashboard.index');
    })->name('beranda');

    Route::get('/dashboard', function () {
        return redirect()->route('beranda');
    })->name('dashboard');

    // Data Master OPD & Pembina
    Route::prefix('master/opd-pembina')->name('master.opd_pembina.')->group(function () {
        Route::get('/', [OpdPembinaController::class, 'index'])->name('index');
        Route::post('/', [OpdPembinaController::class, 'store'])->name('store');
        Route::put('/{id}', [OpdPembinaController::class, 'update'])->name('update');
        Route::delete('/{id}', [OpdPembinaController::class, 'destroy'])->name('destroy');
    });

    // Data Master Periode & Tenggat
    Route::prefix('master/periode-tenggat')->name('master.periode_tenggat.')->group(function () {
        Route::get('/', [PeriodeTenggatController::class, 'index'])->name('index');
        Route::post('/', [PeriodeTenggatController::class, 'store'])->name('store');
        Route::put('/{id}', [PeriodeTenggatController::class, 'update'])->name('update');
        Route::delete('/{id}', [PeriodeTenggatController::class, 'destroy'])->name('destroy');
    });

    // Data Master Acuan Romantik
    Route::prefix('master/acuan-romantik')->name('master.acuan_romantik.')->group(function () {
        Route::get('/', [AcuanRomantikController::class, 'index'])->name('index');
        Route::post('/', [AcuanRomantikController::class, 'store'])->name('store');
        Route::put('/{id}', [AcuanRomantikController::class, 'update'])->name('update');
        Route::delete('/{id}', [AcuanRomantikController::class, 'destroy'])->name('destroy');
    });

    // Pencarian kamus SDSN / API DNA BPS (opsional)
    Route::get('/metadata-sdsn/cari', [MetadataPengajuanController::class, 'searchSdsn'])
        ->name('metadata.sdsn.search');

    // Modul 3 Metadata Inti (dipisah per file Blade ms_*)
    Route::prefix('metadata/{pengajuan}')->name('metadata.')->group(function () {
        Route::get('/', [MetadataPengajuanController::class, 'edit'])->name('edit');

        Route::get('/ms-kegiatan', [MetadataPengajuanController::class, 'msKegiatan'])->name('ms_kegiatan');
        Route::get('/ms-variabel', [MetadataPengajuanController::class, 'msVariabel'])->name('ms_variabel');
        Route::get('/ms-indikator', [MetadataPengajuanController::class, 'msIndikator'])->name('ms_indikator');

        Route::put('/kegiatan', [MetadataPengajuanController::class, 'saveKegiatan'])->name('kegiatan.save');

        // CRUD MS-Variabel
        Route::post('/variabel', [MetadataPengajuanController::class, 'storeVariabel'])->name('variabel.store');
        Route::put('/variabel/{variabel}', [MetadataPengajuanController::class, 'updateVariabel'])->name('variabel.update');
        Route::delete('/variabel/{variabel}', [MetadataPengajuanController::class, 'destroyVariabel'])->name('variabel.destroy');

        // CRUD MS-Indikator
        Route::post('/indikator', [MetadataPengajuanController::class, 'storeIndikator'])->name('indikator.store');
        Route::put('/indikator/{indikator}', [MetadataPengajuanController::class, 'updateIndikator'])->name('indikator.update');
        Route::delete('/indikator/{indikator}', [MetadataPengajuanController::class, 'destroyIndikator'])->name('indikator.destroy');

        Route::post('/salin-tahun-lalu', [MetadataPengajuanController::class, 'copyPreviousYear'])->name('copy');
        Route::post('/submit', [MetadataPengajuanController::class, 'submit'])->name('submit');
        Route::get('/unduh/{format}', [MetadataPengajuanController::class, 'downloadForm'])
            ->whereIn('format', ['word', 'pdf'])
            ->name('download');
    });
});
