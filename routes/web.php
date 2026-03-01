<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController; 
use Illuminate\Support\Facades\Route;

// Redirect awal ke login
Route::get('/', function () {
    return redirect('/login');
});

// Grup besar untuk semua yang sudah Login
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Akses Admin/Petugas
    Route::middleware(['auth'])->group(function () {
        
        // Route untuk Data Kelas (CRUD)
        Route::resource('kelas', KelasController::class);
        
        // --- ROUTE PENILAIAN ---
        // Menampilkan daftar kelas (Daftar Tugas)
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');

        // Membuka form detail penilaian untuk satu kelas
        Route::get('/penilaian/create/{id}', [PenilaianController::class, 'create'])->name('penilaian.create');

        // Menyimpan hasil penilaian (Foto, Skor, Keterangan)
        Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store');

        // Route untuk update (Opsional)
        Route::patch('/penilaian/{id}', [PenilaianController::class, 'update'])->name('penilaian.update');
        
        // --- ROUTE LAPORAN (SUDAH DIPERBAIKI) ---
        // Diarahkan ke LaporanController agar tidak error "undefined method"
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        // Route untuk download PDF
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        // Route untuk download Excel
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
        });

    // 3. Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';