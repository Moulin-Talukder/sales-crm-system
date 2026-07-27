<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CRMController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('employees', EmployeeController::class);
    Route::get('/crm/lost-customers', [CRMController::class, 'lostCustomers'])
    ->name('crm.lost-customers');
    Route::get('/crm/customers/{customer}/assign', [CRMController::class, 'assign'])
    ->name('crm.assign');

    Route::post('/crm/customers/{customer}/assign', [CRMController::class, 'storeAssignment'])
        ->name('crm.assign.store');
});

require __DIR__.'/auth.php';
