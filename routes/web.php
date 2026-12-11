<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ItemTypeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('landing');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shared routes (available to both employees and admins)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employee specific product request and view routes
    Route::get('/requestable-assets', [ProductController::class, 'requestableIndex'])->name('products.requestable');
    Route::post('/products/{product}/request', [ProductController::class, 'requestProduct'])->name('products.request');
    Route::post('/custom-product-request', [ProductController::class, 'requestCustomProduct'])->name('products.request-custom');
    Route::get('/my-assets', [ProductController::class, 'myAssetsIndex'])->name('products.my-assets');
    Route::get('/my-requests', [ProductController::class, 'myRequestsIndex'])->name('products.my-requests');
    // Admin only routes
    Route::middleware(['admin'])->group(function () {
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('item-types', ItemTypeController::class);
        Route::resource('employees', EmployeeController::class);
        Route::post('/employees/{employee}/relink', [EmployeeController::class, 'relink'])->name('employees.relink');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        
        // Product Management (Write routes + Index list)
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/products/next-code', [ProductController::class, 'getNextCode'])->name('products.next-code');
        Route::patch('/products/{product}/assign', [ProductController::class, 'assignEmployee'])->name('products.assign');
        
        // Admin Asset Requests management
        Route::get('/requests', [\App\Http\Controllers\ProductRequestController::class, 'index'])->name('requests.index');
        Route::patch('/requests/{productRequest}/approve', [\App\Http\Controllers\ProductRequestController::class, 'approve'])->name('requests.approve');
        Route::patch('/requests/{productRequest}/reject', [\App\Http\Controllers\ProductRequestController::class, 'reject'])->name('requests.reject');
    });

    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
});

require __DIR__.'/auth.php';








