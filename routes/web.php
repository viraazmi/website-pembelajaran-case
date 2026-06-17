<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\SiswaMateriController;
use App\Http\Controllers\SiswaStatistikController;
use App\Http\Controllers\GuruDashboardController;

/*
|--------------------------------------------------------------------------
| Root Redirect
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role == 1
            ? redirect()->route('guru.dashboard')
            : redirect()->route('siswa.dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login-proses', [AuthController::class, 'prosesLogin'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register-proses', [AuthController::class, 'prosesRegister'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Guru
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin_guru')->name('guru.')->group(function () {

    // Dashboard
     Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

    // Materi — pakai controller agar $materi tersedia di view
    Route::get('/materi', [MateriController::class, 'index'])->name('materi');
    Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.update');
    Route::post('/materi/store', [MateriController::class, 'store'])->name('materi.store');
    Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');

    // Quiz & lainnya (nanti ganti ke controller kalau sudah ada)
    Route::get('/quiz', fn() => view('admin_guru.quiz'))->name('quiz');
    Route::get('/data_siswa', fn() => view('admin_guru.data_siswa'))->name('data_siswa');
    Route::get('/statistik', fn() => view('admin_guru.statistik'))->name('statistik');

    // Profil
    Route::get('/profil', [ProfilController::class, 'lihat'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});

/*
|--------------------------------------------------------------------------
| Dashboard Siswa
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('siswa')->name('siswa.')->group(function () {

    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
Route::get('/materi', [SiswaMateriController::class, 'index'])->name('materi');
    Route::get('/quiz', fn() => view('siswa.quiz'))->name('quiz');
    Route::get('/statistik', [SiswaStatistikController::class, 'index'])->name('statistik');

    // Profil Siswa
    Route::get('/profil', [ProfilController::class, 'lihat'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});