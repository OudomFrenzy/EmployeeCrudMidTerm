<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employees (FULL CRUD)
    Route::resource('employees', EmployeeController::class);

    // Account page (IMPORTANT FIX)
    Route::get('/account', function () {
        return view('account', [
            'user' => auth()->user()
        ]);
    })->name('account');

    // Account edit page
    Route::get('/account/edit', function () {
        return view('account', [
            'user' => auth()->user()
        ]);
    })->name('account.edit');

    // Account update (simple version)
    Route::post('/account', [ProfileController::class, 'update'])->name('account.update');
});

require __DIR__.'/auth.php';