<?php

use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/products');
});

Route::get('/products', [ProductsController::class , 'index'])->name('products.index');
Route::get('/products/data', [ProductsController::class , 'data'])->name('products.data');
Route::post('/products', [ProductsController::class , 'store'])->name('products.store');
Route::put('/products/{product}', [ProductsController::class , 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductsController::class , 'destroy'])->name('products.destroy');
