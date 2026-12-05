<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportPdfController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return view('welcome');
});

/*
|----------------------------------------------------------------------
| User & Admin
|----------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // melihat daftar barang
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    // melihat detail barang
    Route::get('/barang/{barang}', [BarangController::class, 'show'])
        ->name('barang.show')
        ->whereNumber('barang');
});

/*
|----------------------------------------------------------------------
| Khusus Admin
|----------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Export PDF
    Route::get('/barang/pdf', [ExportPdfController::class, 'index'])
        ->name('barang.pdf');

    // Activity Log
    Route::get('/activity-log', [ActivityLogController::class, 'index'])
        ->name('activity-log.index');

    // CRUD Barang khusus Admin
    Route::resource('barang', BarangController::class)
        ->except(['index', 'show'])
        ->whereNumber('barang');
});

require __DIR__ . '/auth.php';
