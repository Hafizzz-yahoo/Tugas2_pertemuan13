<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/buku/search', [BukuController::class, 'search'])
    ->name('buku.search');

Route::get('/buku/export', [BukuController::class, 'export'])
    ->name('buku.export');

Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])
    ->name('buku.bulk-delete');

// Buku
Route::resource('buku', BukuController::class);

Route::get('/anggota/export', [AnggotaController::class, 'export'])
    ->name('anggota.export');

// Anggota
Route::resource('anggota', AnggotaController::class)
    ->parameters([
        'anggota' => 'anggota',
    ]);