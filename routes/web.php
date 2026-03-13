<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;


/*Route::get('/', function () {
    return view('welcome');
});*/


// Rutas de Productos
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

// Rutas de Categorías (Resource simplifica todo)
Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);