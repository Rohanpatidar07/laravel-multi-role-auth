<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showRegister'])->name('register.form');
    Route::post('register', [AuthController::class, 'register'])->name('register.store');

    Route::get('login', [AuthController::class, 'showLogin'])->name('login.form');
    Route::post('login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        if (auth()->user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->role == 'manager') {
            return redirect()->route('manager.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    })->name('dashboard');

    Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/manager/dashboard', [AuthController::class, 'managerDashboard'])->name('manager.dashboard');
    Route::get('/user/dashboard', [AuthController::class, 'userDashboard'])->name('user.dashboard');

    Route::get('user/{id}/edit', [AuthController::class, 'edit'])->name('user.edit');
    Route::post('user/{id}/update', [AuthController::class, 'update'])->name('user.update');

    Route::get('change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::delete('user/{id}', [AuthController::class, 'destroy'])->name('user.destroy');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
