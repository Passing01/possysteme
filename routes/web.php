<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Products routes
Route::resource('products', ProductController::class)->middleware('auth');
Route::post('/products/search-barcode', [ProductController::class, 'searchByBarcode'])
    ->name('products.search-barcode')->middleware('auth');

// routes/web.php
Route::get('/products/{product}/barcode', [ProductController::class, 'printBarcode'])
    ->name('products.barcode.print')->middleware('auth');

// Categories routes
Route::resource('categories', CategoryController::class)->middleware('auth');

// Sales routes
Route::resource('sales', SaleController::class)->middleware('auth');
Route::get('/sales/{sale}/receipt', [SaleController::class, 'printReceipt'])
    ->name('sales.receipt')->middleware('auth');


// Reports routes
Route::get('/reports/daily', [ReportController::class, 'daily'])
    ->name('reports.daily')->middleware('auth');

// routes/web.php

Route::get('/products/import', [ImportController::class, 'showImportForm'])->name('products.import');
Route::post('/products/import/excel', [ImportController::class, 'importExcel'])->name('products.import.excel');
Route::post('/products/import/pdf', [ImportController::class, 'importPdf'])->name('products.import.pdf');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// User management (manager or owner)
Route::middleware(['auth','role:manager,owner'])->group(function () {
    Route::get('/users', [\App\Http\Controllers\UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [\App\Http\Controllers\UserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [\App\Http\Controllers\UserManagementController::class, 'store'])->name('users.store');
});

require __DIR__.'/auth.php';
