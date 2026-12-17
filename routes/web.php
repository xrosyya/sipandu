<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'approved', 'role:admin'])->group(function () {
    Route::get('/pengajuan', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/pengajuan/{application}', [ApplicationController::class, 'show'])->whereNumber('application')->name('applications.show');
    Route::get('/pengajuan/{application}/dokumen', [ApplicationController::class, 'downloadDocument'])->whereNumber('application')->name('applications.document');
});

Route::middleware(['auth', 'approved', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', function () {
        return redirect()->route('applications.index');
    })->name('applications.index');
    Route::get('/pengajuan/create', [AdminController::class, 'createApplication'])->name('applications.create');
    Route::post('/pengajuan', [AdminController::class, 'storeApplication'])->name('applications.store');
    Route::get('/master-desa', [AdminController::class, 'villages'])->name('villages.index');
    Route::post('/master-desa', [AdminController::class, 'storeVillage'])->name('villages.store');
    Route::put('/master-desa/{village}', [AdminController::class, 'updateVillage'])->name('villages.update');
    Route::delete('/master-desa/{village}', [AdminController::class, 'deleteVillage'])->name('villages.destroy');
    Route::patch('/pengajuan/{application}', [AdminController::class, 'updateApplication'])->name('applications.update');
    Route::get('/laporan', [DashboardController::class, 'adminReport'])->name('reports.index');
    Route::get('/laporan/export-excel', [DashboardController::class, 'exportAdminExcel'])->name('reports.export.excel');
    Route::get('/laporan/export-semua-excel', [DashboardController::class, 'exportAllAdminExcel'])->name('reports.export.all.excel');
    Route::get('/template-dokumen', [TemplateController::class, 'index'])->name('templates.index');
    Route::post('/template-dokumen', [TemplateController::class, 'store'])->name('templates.store');
    Route::get('/template-dokumen/{template}/unduh', [TemplateController::class, 'download'])->name('templates.download');
    Route::delete('/template-dokumen/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');
});

