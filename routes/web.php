<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth')->group(function () {
    // Shared Dashboard (restricted to ppic and admin by user request, but usually dashboard is for everyone.
    // I'll follow user request: "PPIC/Supervisor hanya bisa akses Dashboard...")
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->middleware('role:ppic,admin')
        ->name('dashboard');

    // Warehouse Access
    Route::middleware('role:warehouse,admin')->group(function() {
        Route::resource('material_arrivals', \App\Http\Controllers\MaterialArrivalController::class);
        Route::resource('stock_import', \App\Http\Controllers\StockImportController::class);
        Route::resource('stock_export', \App\Http\Controllers\StockExportController::class);
        Route::resource('rack_locations', \App\Http\Controllers\RackLocationController::class);
        Route::resource('material_usages', \App\Http\Controllers\MaterialUsageController::class);
        Route::get('/api/material-info', [\App\Http\Controllers\MaterialUsageController::class, 'getMaterialInfo'])->name('api.material_info');
    });

    // PPIC Access
    Route::middleware('role:ppic,admin')->group(function() {
        Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/clustering', [\App\Http\Controllers\ClusteringController::class, 'index'])->name('clustering.index');
        Route::post('/clustering/run', [\App\Http\Controllers\ClusteringController::class, 'run'])->name('clustering.run');
    });

    // Admin Only
    Route::middleware('role:admin')->group(function() {
        Route::resource('users', \App\Http\Controllers\UserController::class);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
