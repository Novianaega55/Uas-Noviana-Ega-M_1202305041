<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Route untuk tampilan web (Blade)
| Akses melalui browser
|--------------------------------------------------------------------------
*/

// halaman awal (opsional)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// dashboard mahasiswa
Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])
    ->name('dashboard');

// CRUD Mahasiswa (WEB)
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
    ->name('mahasiswa.store');

Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])
    ->name('mahasiswa.edit');

Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])
    ->name('mahasiswa.update');

Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
    ->name('mahasiswa.destroy');
