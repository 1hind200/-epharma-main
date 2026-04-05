<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ComplaintController;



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
        Route::get('/profile', [PharmacyController::class, 'profile'])->name('pharmacy.profile');
Route::post('/profile/update', [PharmacyController::class, 'updateProfile'])->name('pharmacy.profile.update');
        Route::get('/dashboard', [PharmacyController::class, 'index'])->name('pharmacy.dashboard');
        Route::resource('medications', MedicationController::class);
   Route::get('/orders', [PharmacyController::class, 'orders'])->name('pharmacy.orders');
Route::post('/orders/{id}/confirm', [PharmacyController::class, 'confirm'])->name('pharmacy.confirm');
Route::post('/orders/{id}/cancel', [PharmacyController::class, 'cancel'])->name('pharmacy.cancel');
      Route::get('/pharmacy/complaints', [ComplaintController::class, 'index'])
    ->name('pharmacy.complaints')
    ->middleware('auth','role:pharmacie');
});

    // LIVREUR
    Route::middleware(['role:livreur'])->prefix('livreur')->group(function () {
        Route::get('/dashboard', [DeliveryController::class, 'index'])->name('delivery.dashboard');
    });
    Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});
//livreur

 Route::get('/livreur/orders', [OrderController::class, 'livreurOrders'])
    ->name('delivery.orders')
    ->middleware('auth', 'role:livreur');

Route::get('/delivery/receipt/{id}', [OrderController::class, 'receiptLivreur'])
    ->name('delivery.receipt')
    ->middleware('auth', 'role:livreur');
    Route::post('/delivery/{id}/accept', [DeliveryController::class, 'accept'])
    ->name('delivery.accept')
    ->middleware('auth','role:livreur');

Route::post('/delivery/{id}/refuse', [DeliveryController::class, 'refuse'])
    ->name('delivery.refuse')
    ->middleware('auth','role:livreur');
   Route::post('/delivery/start/{id}', [DeliveryController::class, 'start'])->name('delivery.start');
Route::post('/delivery/done/{id}', [DeliveryController::class, 'done'])->name('delivery.done');

Route::get('/delivery/status', [DeliveryController::class, 'status'])
    ->name('delivery.status');
    

    // CLIENT (THIS IS THE IMPORTANT PART)
    Route::middleware(['role:client'])->group(function () {
         Route::get('/catalogue', [ClientController::class, 'catalogue'])->name('client.catalogue');
        Route::get('/dashboard', [ClientController::class, 'index'])->name('client.dashboard');

        // ✅ CORRECT catalogue route (NO prefix)
       
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
      Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

Route::post('/orders/{id}/quantity', [OrderController::class, 'updateQuantity'])->name('orders.quantity');
   
Route::get('/checkout', [OrderController::class, 'CheckoutPage'])->name('checkout.page');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');


route::get('/search-medications', [ClientController::class, 'search']);
       
Route::get('/profile', [ClientController::class, 'profile'])->name('client.profile');
Route::post('/profile/update', [ClientController::class, 'updateProfile'])->name('client.profile.update');

Route::get('/client/receipt/{id}', [OrderController::class, 'receiptClient'])->name('client.receipt')
->middleware('auth', 'role:client');



Route::post('/complaint', [ComplaintController::class, 'store'])
    ->name('complaint.store')
    ->middleware('auth','role:client');

Route::get('/pharmacy/complaints', [ComplaintController::class, 'index'])
    ->name('pharmacy.complaints')
    ->middleware('auth','role:pharmacie');


});

});