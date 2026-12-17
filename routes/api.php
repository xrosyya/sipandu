<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login');

    Route::middleware(['auth:sanctum', 'approved', 'role:admin'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/user', function (Request $request) {
            return response()->json([
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
                'village' => $request->user()->village,
            ]);
        })->name('user');

        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [ApplicationController::class, 'show'])
            ->whereNumber('application')
            ->name('applications.show');
        Route::get('/applications/{application}/document', [ApplicationController::class, 'downloadDocument'])
            ->whereNumber('application')
            ->name('applications.document');

        Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
            Route::get('/villages', [AdminController::class, 'villages'])->name('villages.index');
            Route::post('/villages', [AdminController::class, 'storeVillage'])->name('villages.store');
            Route::put('/villages/{village}', [AdminController::class, 'updateVillage'])->name('villages.update');
            Route::delete('/villages/{village}', [AdminController::class, 'deleteVillage'])->name('villages.destroy');
            Route::patch('/applications/{application}', [AdminController::class, 'updateApplication'])
                ->name('applications.update');
        });
    });
});

Route::middleware(['auth:sanctum', 'approved', 'role:admin'])->get('/user', function (Request $request) {
    return response()->json([
        'id' => $request->user()->id,
        'name' => $request->user()->name,
        'email' => $request->user()->email,
        'role' => $request->user()->role,
        'village' => $request->user()->village,
    ]);
});
