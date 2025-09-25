<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin
Route::middleware(['auth','checkRole:admin'])->prefix('admin')->group(function () {
        Route::view('/dashboard', 'admin.dashboardAdmin')->name('dashboard.admin');
    });

// User
Route::middleware(['auth','checkRole:user'])->prefix('user')->group(function () {
        Route::view('/dashboard', 'user.dashboardUser')->name('dashboard.user');
    });

// (TIDAK perlu /dashboard netral)
require __DIR__.'/auth.php';
