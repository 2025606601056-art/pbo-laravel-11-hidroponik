<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CropBatchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\NutrientController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SensorLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'landing'])->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/installations', [InstallationController::class, 'index'])->name('installations.index');
    Route::post('/installations', [InstallationController::class, 'store'])->name('installations.store');
    Route::put('/installations/{installation}', [InstallationController::class, 'update'])->name('installations.update');
    Route::delete('/installations/{installation}', [InstallationController::class, 'destroy'])->name('installations.destroy');

    Route::get('/batches', [CropBatchController::class, 'index'])->name('batches.index');
    Route::post('/batches', [CropBatchController::class, 'store'])->name('batches.store');
    Route::put('/batches/{batch}', [CropBatchController::class, 'update'])->name('batches.update');
    Route::delete('/batches/{batch}', [CropBatchController::class, 'destroy'])->name('batches.destroy');
    Route::post('/harvests', [CropBatchController::class, 'storeHarvest'])->name('harvests.store');

    Route::get('/nutrients', [NutrientController::class, 'index'])->name('nutrients.index');
    Route::post('/nutrients', [NutrientController::class, 'store'])->name('nutrients.store');
    Route::put('/nutrients/{nutrient}', [NutrientController::class, 'update'])->name('nutrients.update');
    Route::delete('/nutrients/{nutrient}', [NutrientController::class, 'destroy'])->name('nutrients.destroy');
    Route::post('/nutrients/{nutrient}/dose', [NutrientController::class, 'dose'])->name('nutrients.dose');

    Route::get('/sensors', [SensorLogController::class, 'index'])->name('sensors.index');
    Route::post('/sensors', [SensorLogController::class, 'store'])->name('sensors.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});