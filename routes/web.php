<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratJalanController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::group(['middleware' => 'auth'], function () {
    Route::resource('dashboard', DashboardController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/surat_jalan', [SuratJalanController::class, 'index'])->name('surat_jalan.index')
        ->middleware('permission:surat-jalan.read');
    Route::get('/surat_jalan/{id}', [SuratJalanController::class, 'show'])->name('surat_jalan.show')
        ->middleware('permission:surat-jalan.read');

    Route::middleware(['role_or_permission:Creator|Super User|surat-jalan.create'])->group(function () {
        Route::get('/surat_jalan/create', [SuratJalanController::class, 'create'])->name('surat_jalan.create');
        Route::post('/surat_jalan', [SuratJalanController::class, 'store'])->name('surat_jalan.store');
    });

    Route::middleware(['role_or_permission:Creator|Super User|surat-jalan.update'])->group(function () {
        Route::get('/surat_jalan/{id}/edit', [SuratJalanController::class, 'edit'])->name('surat_jalan.edit');
        Route::put('/surat_jalan/{id}', [SuratJalanController::class, 'update'])->name('surat_jalan.update');
        Route::delete('/surat_jalan/{id}', [SuratJalanController::class, 'destroy'])->name('surat_jalan.destroy')
            ->middleware('permission:surat-jalan.delete');
    });

    Route::middleware(['role_or_permission:Admin|Super User|scan-tracking.scan'])->group(function () {
        Route::get('/scan', [SuratJalanController::class, 'scan'])->name('surat_jalan.scan');
        Route::post('/update-tracking', [SuratJalanController::class, 'updateTracking'])->name('surat_jalan.update_tracking');
        Route::post('/surat-jalan/{id}/upload-pod', [SuratJalanController::class, 'uploadPod'])->name('surat_jalan.upload_pod');
    });

    Route::middleware(['role:Super User'])->group(function () {
        Route::resource('groups', \App\Http\Controllers\GroupController::class);
        Route::resource('users', \App\Http\Controllers\UserController::class)->only(['index', 'edit', 'update']);
    });
});