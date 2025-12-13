<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryReportController;

Route::get('login'                     ,[AuthController::class, 'showLoginForm'])->name('login');
Route::post('login'                    ,[AuthController::class, 'login'])->name('post.login');

Route::middleware(['auth_check'])->group(function (){
    Route::get('/'                     ,[EmployeeController::class, 'index'])->name('index');
    
    Route::get('/create-employee'      ,[EmployeeController::class, 'create'])->name('employees.add');
    Route::post('/create-employee'     ,[EmployeeController::class, 'store'])->name('employees.create');
    Route::get('/edit-employee/{id}'   ,[EmployeeController::class, 'edit'])->name('employees.edit');
    Route::post('/update-employee/{id}',[EmployeeController::class, 'update'])->name('employees.update');
    Route::post('/delete-employee/{id}',[EmployeeController::class, 'destroy'])->name('employees.delete');
     Route::get('/salary-report'       ,[SalaryReportController::class, 'report'])->name('salary-report');
    Route::post('/logout'              ,[AuthController::class    , 'logout'])->name('logout');
});


