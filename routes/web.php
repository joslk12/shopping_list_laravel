<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShoppingListController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', [ShoppingListController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('shopping-lists', ShoppingListController::class);
    Route::post('shopping-lists/{shoppingList}/products', [ShoppingListController::class, 'addProduct'])->name('shopping-lists.add-product');
    Route::delete('shopping-lists/{shoppingList}/products/{product}', [ShoppingListController::class, 'removeProduct'])->name('shopping-lists.remove-product');
    
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::resource('products', ProductController::class)->except(['index']);
});

require __DIR__.'/settings.php';
