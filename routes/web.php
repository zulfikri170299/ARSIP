<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratController;
use Illuminate\Support\Facades\Route;

// Root route is handled in auth.php

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('surat/export', [SuratController::class, 'exportExcel'])->name('surat.export');
    Route::get('surat/cetak-pdf', [SuratController::class, 'cetakPdf'])->name('surat.pdf');

    Route::resource('surat', SuratController::class);
    Route::post('surat/{surat}/terima', [SuratController::class, 'terimaSurat'])->name('surat.terima');
    Route::post('surat/{surat}/naikkan', [SuratController::class, 'naikkanKeKabag'])->name('surat.naikkan');
    Route::post('surat/{surat}/disposisi', [SuratController::class, 'storeDisposisi'])->name('surat.disposisi');
    Route::post('surat/{surat}/distribusi-batch', [SuratController::class, 'distribusiBatch'])->name('surat.distribusi_batch');
    Route::post('surat/{surat}/proses', [SuratController::class, 'prosesDiBagian'])->name('surat.proses');
    Route::post('surat/{surat}/selesai', [SuratController::class, 'selesaiDiBagian'])->name('surat.selesai');
    Route::post('surat/{surat}/approve-delete', [SuratController::class, 'approveDelete'])->name('surat.approve_delete');
    Route::post('surat/{surat}/reject-delete', [SuratController::class, 'rejectDelete'])->name('surat.reject_delete');
});

require __DIR__.'/auth.php';
