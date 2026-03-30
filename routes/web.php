<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    // ADMIN
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    });

    // PHARMACY
    Route::middleware(['role:pharmacie'])->prefix('pharmacy')->group(function () {
        Route::get('/dashboard', [PharmacyController::class, 'index'])->name('pharmacy.dashboard');
        Route::resource('medications', MedicationController::class);
    });

    // LIVREUR
    Route::middleware(['role:livreur'])->prefix('livreur')->group(function () {
        Route::get('/dashboard', [DeliveryController::class, 'index'])->name('delivery.dashboard');
    });
    Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

    // CLIENT (THIS IS THE IMPORTANT PART)
    Route::middleware(['role:client'])->group(function () {
        Route::get('/dashboard', [ClientController::class, 'index'])->name('client.dashboard');

        // ✅ CORRECT catalogue route (NO prefix)
        Route::get('/catalogue', [ClientController::class, 'catalogue'])->name('client.catalogue');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
      Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

Route::post('/orders/{id}/quantity', [OrderController::class, 'updateQuantity'])->name('orders.quantity');

Route::post('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
        });

});