<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryReportController;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth.custom','admin'])->group(function () {
    Route::resource('employees', EmployeeController::class);
    Route::get('salary-report', [SalaryReportController::class, 'index'])->name('salary.report');
});

Route::get('/', function () {
    return redirect()->route('employees.index');
});
