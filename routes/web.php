<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\SalesPersonCreateController;


// sales manager imports
use App\Http\Controllers\SalesManager\SalesDashboardController;
use App\Http\Controllers\SalesManager\CustomerController;
use App\Http\Controllers\SalesManager\ServiceController;



Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Route::get('/superadmin/dashboard', [DashboardController::class, 'index'])
//     // ->middleware('auth')
//     ->name('superadmin.dashboard');
    
    
Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
            
            
            
        Route::get('/salesman', [SalesPersonCreateController::class, 'index'])
            ->name('sales-index');   
            
        Route::get('/create-salesman', [SalesPersonCreateController::class, 'create'])
            ->name('create-salesman');
            
        Route::post('/store-salesman', [SalesPersonCreateController::class, 'store'])
            ->name('store-salesman');
            
            Route::post('/toggle-manager-status/{id}', [SalesPersonCreateController::class, 'toggleStatus'])
        ->name('toggle-manager-status');

    });
    
    
    
    
    
    
    
Route::prefix('salesmanager')
    ->name('sales.')
    ->middleware('auth')
    ->group(function () {


        // main home page
        Route::get('/dashboard', [SalesDashboardController::class, 'index'])
            ->name('dashboard');
            
            
            // customers routes
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers');
        Route::get('/create-customers', [CustomerController::class, 'show'])
            ->name('create-customers');
        Route::post('/store-customers', [CustomerController::class, 'store'])
            ->name('store-customers');
            
        Route::get('customers/edit/{id}', [CustomerController::class, 'edit'])->name('customers-edit');
            
    Route::delete('customers/{id}', [CustomerController::class, 'destroy'])
    ->name('customers-destroy');
            
        Route::post('/toggle-customer-status/{id}', [CustomerController::class, 'toggleStatus'])
        ->name('toggle-customer-status');
        
        
        // Services routes
        Route::get('/service', [ServiceController::class, 'index'])
            ->name('service');
        Route::get('/create-service', [ServiceController::class, 'show'])
            ->name('create-service');
        Route::post('/store-service', [ServiceController::class, 'store'])
            ->name('store-service');
            
        Route::get('service/edit/{id}', [ServiceController::class, 'edit'])->name('service-edit');
            
    Route::delete('service/{id}', [ServiceController::class, 'destroy'])
    ->name('service-destroy');
            
        Route::post('/toggle-service-status/{id}', [ServiceController::class, 'toggleStatus'])
        ->name('toggle-service-status');
        
      

    });
