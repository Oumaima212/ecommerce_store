<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('livewire.home');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/mai_dlices', [CollectionController::class, 'index'])->name('mai_dlices.index');
Route::get('/mai_dlices/{slug}', [CollectionController::class, 'show'])->name('mai_dlices.show');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/search', [ProductController::class, 'search'])->name('product.search');

Route::get('/checkout-panier', [CheckoutController::class, 'checkoutPanier'])->name('checkout.panier');
Route::get('/checkout/{id}', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{id}', [OrderController::class, 'store'])->name('order.store');

Route::post('/order-panier', [OrderController::class, 'storePanier'])->name('order.panier');
// Affichage de la page panier
Route::get('/order-panier', [OrderController::class, 'index'])->name('order.panier');

// Soumission de la commande à partir du panier


Route::get('/contact', function () {
    return view('contact.contact');
})->name('contact');





