<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', [EmployeeController::class, 'index'])->name('dashboard');
Route::get('/create-employee', [EmployeeController::class, 'create'])->name('create.employee');
Route::post('/create-employee', [EmployeeController::class, 'store'])->name('store.employee');
Route::delete('/delete-employee/{employee}', [EmployeeController::class, 'destroy'])->name('delete.employee');

