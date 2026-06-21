<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Demonstration of Role Based Access Control (RBAC)
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/settings', function () {
        return view('dashboard'); // Just for demonstration
    })->name('admin.settings');
});

Route::middleware(['auth', 'role:Manager|Admin'])->group(function () {
    Route::get('/manager/reports', function () {
        return view('dashboard'); // Just for demonstration
    })->name('manager.reports');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
