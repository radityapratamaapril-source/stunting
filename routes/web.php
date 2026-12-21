<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StuntingController;

// ==========================================
// 1. DASHBOARD & UTAMA
// ==========================================
Route::get('/', [StuntingController::class, 'index'])->name('dashboard');
Route::post('/stunting/import-master', [StuntingController::class, 'importFileMaster'])->name('stunting.import.master');
Route::delete('/stunting/delete-all', [StuntingController::class, 'deleteAll'])->name('stunting.delete.all');


// ==========================================
// 2. MODUL PENKES & POSYANDU (Sheet 1 & Sheet 2)
// ==========================================
Route::get('/penkes', [StuntingController::class, 'indexPenkes'])->name('penkes');
Route::post('/penkes', [StuntingController::class, 'storePenkes'])->name('penkes.store');
Route::post('/penkes/import', [StuntingController::class, 'importPenkes'])->name('penkes.import');

// Route Delete All Penkes (Disamakan menjadi DELETE agar cocok dengan form di view)
Route::delete('/penkes/delete-all', [StuntingController::class, 'deleteAllPenkes'])->name('penkes.destroyAll');
Route::put('/penkes/{id}', [StuntingController::class, 'updatePenkes'])->name('penkes.update');
Route::delete('/penkes/{id}', [StuntingController::class, 'destroyPenkes'])->name('penkes.destroy');



// ==========================================
// 3. WILAYAH & DETAIL ANAK STUNTING
// ==========================================
Route::get('/wilayah/{slug}', [StuntingController::class, 'show'])->name('wilayah.show');
Route::post('/wilayah/{slug}/anak', [StuntingController::class, 'storeAnak'])->name('stunting.store.anak');
Route::put('/wilayah/{slug}/anak/{id}', [StuntingController::class, 'updateAnak'])->name('stunting.update.anak');
Route::delete('/wilayah/{slug}/anak/{id}', [StuntingController::class, 'destroyAnak'])->name('stunting.destroy.anak');

// Import & Template Excel Per Wilayah
Route::post('/wilayah/{slug}/import', [StuntingController::class, 'importFileAnak'])->name('stunting.import.anak');
Route::get('/wilayah/{slug}/template', [StuntingController::class, 'downloadTemplateExcel'])->name('stunting.template');

// Hapus Rekap Bulanan
Route::delete('/wilayah/{slug}/bulan/{bulanIndex}', [StuntingController::class, 'destroyBulan'])->name('stunting.destroy.bulan');