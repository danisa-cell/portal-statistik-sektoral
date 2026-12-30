<?php

use App\Http\Controllers\AcuanRomantikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LiveChatWaController;
use App\Http\Controllers\ManajemenPenggunaController;
use App\Http\Controllers\MetadataPengajuanController;
use App\Http\Controllers\NotifikasiTenggatController;
use App\Http\Controllers\OpdPembinaController;
use App\Http\Controllers\PemeriksaanRevisiController;
use App\Http\Controllers\PengaturanAkunController;
use App\Http\Controllers\PeriodeTenggatController;
use App\Http\Controllers\StatusIndahController;
use Illuminate\Support\Facades\Route;

// Tamu / belum login -> halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Sudah login -> logout, beranda, notifikasi, live chat & wa, pengaturan akun, data master, manajemen pengguna, & modul metadata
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

    // Notifikasi & Pengingat
    Route::get('/notifikasi-pengingat', [NotifikasiTenggatController::class, 'index'])
        ->name('notifikasi.index');

    // Live Chat & WA
    Route::get('/live-chat-wa', [LiveChatWaController::class, 'index'])
        ->name('chat.index');
    Route::post('/live-chat-wa/kirim', [LiveChatWaController::class, 'store'])
        ->name('chat.store');
    Route::post('/live-chat-wa/kontak', [LiveChatWaController::class, 'storeKontak'])
        ->name('chat.kontak.store');
    Route::delete('/live-chat-wa/kontak/{id}', [LiveChatWaController::class, 'destroyKontak'])
        ->name('chat.kontak.destroy');

    // Pengaturan Akun & Impersonate / Switch Profile
    Route::prefix('akun')->name('akun.')->group(function () {
        Route::get('/profil', [PengaturanAkunController::class, 'profil'])->name('profil');
        Route::put('/profil', [PengaturanAkunController::class, 'updateProfil'])->name('profil.update');
        Route::put('/password', [PengaturanAkunController::class, 'updatePassword'])->name('password.update');
        Route::get('/impersonate', [PengaturanAkunController::class, 'impersonateIndex'])->name('impersonate');
    });

    Route::post('/impersonate/start', [PengaturanAkunController::class, 'impersonateStart'])->name('impersonate.start');
    Route::post('/impersonate/stop', [PengaturanAkunController::class, 'impersonateStop'])->name('impersonate.stop');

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

    // Manajemen Pengguna & Hak Akses
    Route::prefix('manajemen-pengguna')->name('manajemen_pengguna.')->group(function () {
        Route::get('/', [ManajemenPenggunaController::class, 'index'])->name('index');
        Route::post('/', [ManajemenPenggunaController::class, 'store'])->name('store');
        Route::put('/hak-akses', [ManajemenPenggunaController::class, 'updateHakAkses'])->name('hak_akses.update');
        Route::put('/{id}', [ManajemenPenggunaController::class, 'update'])->name('update');
        Route::delete('/{id}', [ManajemenPenggunaController::class, 'destroy'])->name('destroy');
    });

    // Pemeriksaan & Revisi Metadata
    Route::get('/metadata/pemeriksaan-revisi', [PemeriksaanRevisiController::class, 'index'])
        ->name('metadata.pemeriksaan.index');
    Route::put('/metadata/pemeriksaan-revisi/{id}/review', [PemeriksaanRevisiController::class, 'review'])
        ->name('metadata.pemeriksaan.review');
    Route::delete('/metadata/pemeriksaan-revisi/{id}', [PemeriksaanRevisiController::class, 'destroy'])
        ->name('metadata.pemeriksaan.destroy');

    // CRUD Monitoring Status Entry INDAH
    Route::get('/metadata/status-indah', [StatusIndahController::class, 'index'])
        ->name('metadata.indah.index');
    Route::post('/metadata/status-indah', [StatusIndahController::class, 'store'])
        ->name('metadata.indah.store');
    Route::put('/metadata/status-indah/{id}', [StatusIndahController::class, 'update'])
        ->name('metadata.indah.update');
    Route::delete('/metadata/status-indah/{id}', [StatusIndahController::class, 'destroy'])
        ->name('metadata.indah.destroy');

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