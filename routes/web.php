<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\JanjiTemuController as AdminJanjiTemuController;

use App\Http\Controllers\Pasien\JanjiTemuController as PasienJanjiTemuController;
use App\Http\Controllers\Dokter\JanjiTemuController as DokterJanjiController;
use App\Http\Controllers\Dokter\RekamMedisController;

/*
|--------------------------------------------------------------------------
| LANDING & AUTH
|--------------------------------------------------------------------------
*/

// landing
Route::get('/', function () {
    return view('pages.home');
});

Route::get('/landing', function () {
    return view('landing');
});

// login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->middleware('redirect.role')
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// register
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        // PASIEN
        Route::resource('pasien', PasienController::class)->except(['show']);

        // DOKTER
        Route::resource('dokter', DokterController::class)->except(['show']);

        // JANJI TEMU
        Route::get('/janji-temu', [AdminJanjiTemuController::class, 'index'])
            ->name('janji-temu.index');

        Route::put('/janji-temu/{id}/setujui', [AdminJanjiTemuController::class, 'setujui'])
            ->name('janji-temu.setujui');

        Route::put('/janji-temu/{id}/batal', [AdminJanjiTemuController::class, 'batal'])
            ->name('janji-temu.batal');

        Route::delete('/janji-temu/{id}', [AdminJanjiTemuController::class, 'destroy'])
            ->name('janji-temu.destroy');

        Route::get('/rekam-medis', [RekamMedisController::class,'index'])
          ->name('rekam-medis.index');

        Route::get('/rekam-medis/{id}', [RekamMedisController::class,'show'])
          ->name('rekam-medis.show');
          
        Route::delete('/rekam-medis/{id}', [RekamMedisController::class,'destroy'])
            ->name('rekam-medis.destroy');
    });

/*
|--------------------------------------------------------------------------
| PASIEN
|--------------------------------------------------------------------------
*/
Route::prefix('pasien')
    ->name('pasien.')
    ->middleware(['auth', 'role:pasien'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Pasien\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/janji-temu', [PasienJanjiTemuController::class, 'index'])
            ->name('janji-temu.index');

        Route::get('/janji-temu/create', [PasienJanjiTemuController::class, 'create'])
            ->name('janji-temu.create');

        Route::post('/janji-temu', [PasienJanjiTemuController::class, 'store'])
            ->name('janji-temu.store');

        Route::delete('/janji-temu/{id}', [PasienJanjiTemuController::class, 'destroy'])
            ->name('janji-temu.destroy');

        Route::get('/janji-temu/{id}', [PasienJanjiTemuController::class, 'show'])->name('janji-temu.show');

        Route::get('/profil', [\App\Http\Controllers\Pasien\ProfilController::class, 'index'])
            ->name('profil');

    });

/*
|--------------------------------------------------------------------------
| DOKTER
|--------------------------------------------------------------------------
*/
Route::prefix('dokter')
    ->name('dokter.')
    ->middleware(['auth', 'role:dokter'])
    ->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Dokter\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/janji-temu', [DokterJanjiController::class, 'index'])
            ->name('janji-temu.index');

        Route::get('/rekam-medis/{id}/create', [RekamMedisController::class, 'create'])
            ->name('rekam-medis.create');

        Route::post('/rekam-medis/{id}', [RekamMedisController::class, 'store'])
            ->name('rekam-medis.store');

        Route::put('/janji-temu/{id}/setujui', [DokterJanjiController::class, 'setujui'])
            ->name('janji-temu.setujui');

        Route::put('/janji-temu/{id}/selesai', [DokterJanjiController::class, 'selesai'])
            ->name('janji-temu.selesai');

        Route::put('/janji-temu/{id}/batal', [DokterJanjiController::class, 'batal'])
            ->name('janji-temu.batal');

        
        
        // Edit rekam medis
        // Route::get('/rekam-medis/{rekam}/edit', [RekamMedisController::class, 'edit'])
        // ->name('rekam-medis.edit');

        // Update rekam medis
        // Route::put('/rekam-medis/{rekam}', [RekamMedisController::class, 'update'])
        // ->name('rekam-medis.update');


        // Route::put('/rekam-medis/{id}/selesai', [RekamMedisController::class, 'selesai'])
        //     ->name('rekam-medis.selesai');
    });
