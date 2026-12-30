<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatabaseBackupController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\MadingController;
use App\Http\Controllers\PembinaController;
use App\Http\Controllers\ProkerController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KesanPesanController;
use App\Http\Controllers\StrukturController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/program-kerja', [PublicController::class, 'proker'])->name('proker');
Route::get('/galeri-mading', [PublicController::class, 'galeri'])->name('galeri');
Route::get('/tentang-kami', [PublicController::class, 'about'])->name('about');
Route::get('/mading/{mading}', [MadingController::class, 'show'])->name('mading.show');
Route::get('/lapor-dps', [PublicController::class, 'lapor'])->name('lapor');
Route::post('/lapor-dps', [AspirasiController::class, 'submit'])
    ->middleware('throttle:30,1')
    ->name('aspirasi.submit');
Route::get('/status-aspirasi', [AspirasiController::class, 'statusForm'])->name('status.form');
Route::post('/status-aspirasi', [AspirasiController::class, 'status'])
    ->middleware('throttle:30,1')
    ->name('status.check');
Route::get('/kesan-pesan', [PublicController::class, 'eventForm'])->name('event.form');
Route::post('/kesan-pesan', [AspirasiController::class, 'feedback'])
    ->middleware('throttle:30,1')
    ->name('event.feedback');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/dashboard/aspirasi', [AspirasiController::class, 'index'])
        ->middleware('role:admin,pengurus')
        ->name('aspirasi.index');
    Route::patch('/dashboard/aspirasi/{aspirasi}', [AspirasiController::class, 'update'])
        ->middleware('role:admin,pengurus')
        ->name('aspirasi.update');
    Route::post('/dashboard/aspirasi/{aspirasi}/rekap', [AspirasiController::class, 'sendRecap'])
        ->middleware('role:admin,pengurus')
        ->name('aspirasi.recap');
    Route::post('/dashboard/aspirasi/{aspirasi}/hasil', [AspirasiController::class, 'finalize'])
        ->middleware('role:admin')
        ->name('aspirasi.finalize');

    Route::get('/dashboard/pembina', [PembinaController::class, 'index'])
        ->middleware('role:admin,pembina')
        ->name('pembina.index');
    Route::get('/dashboard/pembina/riwayat', [PembinaController::class, 'history'])
        ->middleware('role:admin,pembina')
        ->name('pembina.riwayat');
    Route::post('/dashboard/pembina/{aspirasi}', [PembinaController::class, 'approve'])
        ->middleware('role:admin,pembina')
        ->name('pembina.approve');

    Route::get('/dashboard/mading', [MadingController::class, 'index'])
        ->middleware('role:admin,pengurus')
        ->name('mading.index');
    Route::get('/dashboard/mading/tambah', [MadingController::class, 'create'])
        ->middleware('role:admin,pengurus')
        ->name('mading.create');
    Route::post('/dashboard/mading', [MadingController::class, 'store'])
        ->middleware('role:admin,pengurus')
        ->name('mading.store');
    Route::get('/dashboard/mading/{mading}/edit', [MadingController::class, 'edit'])
        ->middleware('role:admin,pengurus')
        ->name('mading.edit');
    Route::put('/dashboard/mading/{mading}', [MadingController::class, 'update'])
        ->middleware('role:admin,pengurus')
        ->name('mading.update');
    Route::delete('/dashboard/mading/{mading}', [MadingController::class, 'destroy'])
        ->middleware('role:admin,pengurus')
        ->name('mading.destroy');

    Route::get('/dashboard/program-kerja', [ProkerController::class, 'manage'])
        ->middleware('role:admin,pengurus')
        ->name('proker.manage');
    Route::post('/dashboard/program-kerja', [ProkerController::class, 'store'])
        ->middleware('role:admin,pengurus')
        ->name('proker.save');
    Route::put('/dashboard/program-kerja/{proker}', [ProkerController::class, 'update'])
        ->middleware('role:admin,pengurus')
        ->name('proker.update');
    Route::delete('/dashboard/program-kerja/{proker}', [ProkerController::class, 'destroy'])
        ->middleware('role:admin,pengurus')
        ->name('proker.destroy');
    Route::patch('/dashboard/program-kerja/{proker}/toggle', [ProkerController::class, 'toggle'])
        ->middleware('role:admin,pengurus')
        ->name('proker.toggle');

    Route::get('/dashboard/galeri', [GaleriController::class, 'manage'])
        ->middleware('role:admin,pengurus')
        ->name('galeri.manage');
    Route::post('/dashboard/galeri', [GaleriController::class, 'upload'])
        ->middleware('role:admin,pengurus')
        ->name('galeri.upload');
    Route::put('/dashboard/galeri/{galeri}', [GaleriController::class, 'update'])
        ->middleware('role:admin,pengurus')
        ->name('galeri.update');
    Route::delete('/dashboard/galeri/{galeri}', [GaleriController::class, 'destroy'])
        ->middleware('role:admin,pengurus')
        ->name('galeri.destroy');

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('/mading', [MadingController::class, 'review'])->name('admin.mading');
        Route::post('/mading/{mading}', [MadingController::class, 'decide'])->name('admin.mading.review');

        Route::get('/akun', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/akun', [AdminController::class, 'userSave'])->name('admin.users.save');
        Route::patch('/akun/{user}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
        Route::patch('/akun/{user}/toggle', [AdminController::class, 'userToggle'])->name('admin.users.toggle');

        Route::get('/kategori', [AdminController::class, 'categories'])->name('admin.categories');
        Route::post('/kategori', [AdminController::class, 'categorySave'])->name('admin.categories.save');
        Route::patch('/kategori/{category}', [AdminController::class, 'categoryUpdate'])->name('admin.categories.update');
        Route::delete('/kategori/{category}', [AdminController::class, 'categoryDelete'])->name('admin.categories.delete');

        Route::get('/backup', [AdminController::class, 'backup'])->name('admin.backup');
        Route::post('/backup', [AdminController::class, 'createBackup'])->name('admin.backup.create');
        Route::get('/backup/{name}/download', [AdminController::class, 'downloadBackup'])->name('admin.backup.file.download');
        Route::delete('/backup/{filename}', [AdminController::class, 'destroyBackup'])
            ->where('filename', '[A-Za-z0-9._-]+')
            ->name('admin.backup.destroy');
        Route::post('/backup-database', [DatabaseBackupController::class, 'download'])->name('admin.backup.download');
        Route::get('/aktivitas', [AdminController::class, 'activityLog'])->name('admin.activity');
    });

    Route::get('/dashboard/events', [EventController::class, 'index'])
        ->middleware('role:admin,pengurus')
        ->name('events.manage');
    Route::post('/dashboard/events', [EventController::class, 'store'])
        ->middleware('role:admin,pengurus')
        ->name('events.store');
    Route::put('/dashboard/events/{event}', [EventController::class, 'update'])
        ->middleware('role:admin,pengurus')
        ->name('events.update');
    Route::delete('/dashboard/events/{event}', [EventController::class, 'destroy'])
        ->middleware('role:admin,pengurus')
        ->name('events.destroy');

    Route::get('/dashboard/kesan-pesan', [KesanPesanController::class, 'index'])
        ->middleware('role:admin,pengurus')
        ->name('kesan-pesan.manage');
    Route::patch('/dashboard/kesan-pesan/{kesanPesan}/toggle', [KesanPesanController::class, 'toggle'])
        ->middleware('role:admin,pengurus')
        ->name('kesan-pesan.toggle');
    Route::delete('/dashboard/kesan-pesan/{kesanPesan}', [KesanPesanController::class, 'destroy'])
        ->middleware('role:admin,pengurus')
        ->name('kesan-pesan.destroy');

    Route::get('/dashboard/struktur', [StrukturController::class, 'manage'])
        ->middleware('role:admin,pengurus')
        ->name('struktur.manage');
    Route::post('/dashboard/struktur', [StrukturController::class, 'store'])
        ->middleware('role:admin,pengurus')
        ->name('struktur.store');
    Route::put('/dashboard/struktur/{struktur}', [StrukturController::class, 'update'])
        ->middleware('role:admin,pengurus')
        ->name('struktur.update');
    Route::delete('/dashboard/struktur/{struktur}', [StrukturController::class, 'destroy'])
        ->middleware('role:admin,pengurus')
        ->name('struktur.destroy');
});
