<?php

use App\Http\Controllers\AdminGuruController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAboutController;
use App\Http\Controllers\AdminDashboardContentController;
use App\Models\About;
use Illuminate\Support\Facades\Route;

// HALAMAN DASHBOARD PENGUNJUNG
Route::get('/', [AdminDashboardContentController::class, 'show'])
    ->name('dashboard');

// HALAMAN DATA GURU PPLG
Route::get('/data-guru', [GuruController::class, 'index'])
    ->name('guru.index');

// HALAMAN ABOUT SAYA PENGUNJUNG
Route::get('/about', function () {
    $about = About::first();

    return view('about', compact('about'));
})->name('about');

// LOGIN ADMIN
Route::get('/admin/login', [AdminController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login.submit');

// HALAMAN ADMIN YANG DILINDUNGI
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // LOGOUT ADMIN
    Route::post('/logout', [AdminController::class, 'logout'])
        ->name('logout');

    // KELOLA DATA GURU
    Route::resource('/data-guru', AdminGuruController::class)
        ->names('guru');

    // KELOLA ABOUT SAYA
    Route::get('/about', [AdminAboutController::class, 'edit'])
        ->name('about.edit');

    Route::put('/about', [AdminAboutController::class, 'update'])
        ->name('about.update');

    // KELOLA ISI DASHBOARD
    Route::get('/kelola-dashboard', [AdminDashboardContentController::class, 'edit'])
        ->name('dashboard-content.edit');

    Route::put('/kelola-dashboard', [AdminDashboardContentController::class, 'update'])
        ->name('dashboard-content.update');

});
