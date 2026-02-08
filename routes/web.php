<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/boutique', [HomeController::class, 'shop'])->name('shop');
Route::get('/a-propos', [HomeController::class, 'about'])->name('about');
Route::get('/produit/{slug}', [ProductController::class, 'show'])->name('product.show');

// Routes panier
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/panier/count', [CartController::class, 'count'])->name('cart.count');

// Routes commande
Route::get('/commander', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/commander', [OrderController::class, 'store'])->name('order.store');



// Routes admin (protégées par authentification)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.products.index');
    });
    Route::resource('products', AdminProductController::class);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
});

// Routes pour les factures
Route::get('/commande/{order}/facture', [App\Http\Controllers\InvoiceController::class, 'download'])
    ->name('order.invoice.download');
Route::get('/commande/{order}/voir-facture', [App\Http\Controllers\InvoiceController::class, 'view'])
    ->name('order.invoice.view');

// Routes d'authentification Breeze
require __DIR__.'/auth.php';