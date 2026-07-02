<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('products.index');
});


Route::get('products/download-report-pdf', [ReportController::class, 'generateMonthlyReport'])->name('products.pdf.all');

// CRUD de productos (Crea la ruta comodín products/{product})
Route::resource('products', ProductController::class);