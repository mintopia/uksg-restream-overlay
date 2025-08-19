<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OverlayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OverlayController::class, 'index'])->name('overlay');

Route::middleware(['auth.basic'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
});
