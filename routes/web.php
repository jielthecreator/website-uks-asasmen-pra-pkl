<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $totalSiswa     = Siswa::count();
    $totalObat      = Obat::count();
    $totalKunjungan = Kunjungan::count();

    return view('dashboard', compact('totalSiswa', 'totalObat', 'totalKunjungan'));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {

    // Route Siswa
    Route::resource('siswa', SiswaController::class);
    Route::get('/datasiswa', [SiswaController::class, 'index'])->name('datasiswa');
    Route::get('/tambahsiswa', [SiswaController::class, 'create'])->name('tambahsiswa');

    // Route obat
    Route::resource('obat', ObatController::class);
    Route::get('/dataobat', [ObatController::class, 'index'])->name('dataobat');
    Route::get('/tambahobat', [ObatController::class, 'create'])->name('tambahobat');

    // Route Kunjungan
    Route::resource('kunjungan', KunjunganController::class);
    Route::get('/datakunjungan', [KunjunganController::class, 'index'])->name('datakunjungan');
    Route::get('/tambahkunjungan', [KunjunganController::class, 'create'])->name('tambahkunjungan');

    // Route Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';