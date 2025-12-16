<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MataKuliahController;

// PUBLIC
Route::get('/', function () {
    return view('welcome');
});

// AUTH
Route::get('/register', [AuthController::class, 'registerPage'])->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');

Route::get('/login', [AuthController::class, 'loginPage'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// PROTECTED ROUTES
Route::middleware('auth.custom')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // MAHASISWA
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::get('/profil', [MahasiswaController::class, 'profil'])->name('profil');
    Route::post('/update-foto', [MahasiswaController::class, 'updateFoto'])->name('update.foto');

    // JURUSAN (pakai nama "jurusan" tanpa slash di depan)
    Route::resource('jurusan', JurusanController::class);

    // MATA KULIAH (PERBAIKAN WAJIB → resource harus pakai "mata-kuliah")
    Route::resource('matakuliah', MataKuliahController::class);
});