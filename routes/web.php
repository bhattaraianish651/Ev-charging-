<?php

use App\Http\Controllers\Admin\StationController  as AdminStationController;

use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;


use App\Http\Controllers\Admin\SessionController as AdminSessionController;

use App\Http\Controllers\Admin\ReviewController as AdminReviewController;



use App\Http\Controllers\User\ReviewController as UserReviewController;



use App\Http\Controllers\Admin\UserController  as AdminUserController;


use App\Http\Controllers\User\StationController as UserStationController;

use App\Http\Controllers\User\ReservationController as UserReservationController;

use App\Http\Controllers\User\ChargingSessionController as UserChargingSessionController;

use App\Http\Controllers\User\paymentController as UserpaymentController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', [HomeController::class, 'index'])->name('home');

//Route::get('/stations', [StationController::class, 'index'])->name('stations.index');

Route::get('/', [UserStationController::class, 'home'])->name('home');
Route::get('/stations', [UserStationController::class, 'index'])->name('stations.index');

Route::get('/stations/{id}', [UserStationController::class, 'show'])->name('stations.show');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {


     // Reservations
    Route::get('/stations/{station}/reserve', [UserReservationController::class, 'create'])->name('reservations.create');
    Route::post('/stations/{station}/reserve', [UserReservationController::class, 'store'])->name('reservations.store');
    
    Route::get('/my-reservations', [UserReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{id}/edit', [UserReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('/reservations/{id}', [UserReservationController::class, 'update'])->name('reservations.update');
    Route::delete('/reservations/{id}', [UserReservationController::class, 'destroy'])->name('reservations.destroy');


    
   
    
     // Proceed to charging
    Route::get('/reservations/proceed/{id}', [UserReservationController::class, 'proceed'])->name('reservations.proceed');

     Route::get('/charging/start/{reservation}', [UserChargingSessionController::class,'start'])->name('charging.start');
    Route::get('/charging/{id}', [UserChargingSessionController::class,'show'])->name('charging.show');
    Route::post('/charging/stop/{id}', [UserChargingSessionController::class,'stop'])->name('charging.stop');
//payment controller
// Payment
// Payment
 Route::get('/payment/esewa/{sessionId}', [UserpaymentController::class, 'showEsewaPayment'])->name('payment.esewa');

    // Verify payment (form submission)
    Route::post('/payment/esewa/verify', [UserpaymentController::class, 'verifyEsewaPayment'])->name('payment.esewa.verify');

    // Success & Failure callbacks
    Route::get('/payment/esewa/success', [UserpaymentController::class, 'paymentSuccess'])->name('payment.esewa.success');
    Route::get('/payment/esewa/failed', [UserpaymentController::class, 'paymentFailure'])->name('payment.esewa.failed');
 
   

    
    // COD
    Route::get('/cod/{id}', [UserpaymentController::class, 'payWithCod'])->name('cod');
Route::post('/cod/{id}', [UserpaymentController::class, 'codPost'])->name('cod.post');

//stripe

    Route::get('/stripe/{id}', [UserpaymentController::class, 'stripe'])->name('stripe');
Route::post('/stripe/{id}', [UserpaymentController::class, 'stripePost'])->name('stripe.post');


    Route::post('/reservations/{reservation}/review', [UserReviewController::class, 'store'])
        ->name('user.reviews.store');

        Route::get('/my-reviews', [UserReviewController::class, 'myReviews'])->name('reviews.my');
    Route::get('/reviews/{id}/edit', [UserReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{id}', [UserReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [UserReviewController::class, 'destroy'])->name('reviews.destroy');

   
     
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




// Dashboard for logged-in users
Route::middleware('auth')->group(function() {
    Route::get('/dashboard', function(){ return view('dashboard'); })->name('dashboard');
});

// Admin routes using direct middleware
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.') // This automatically prefixes route names with 'admin.'
    ->group(function() {
        // Admin Dashboard
        Route::get('dashboard', [AdminController::class,'index'])->name('dashboard');

        // Charging Stations CRUD
        Route::get('stations', [AdminStationController::class,'index'])->name('stations.index');
        Route::get('stations/create', [AdminStationController::class,'create'])->name('stations.create');
        Route::post('stations/store', [AdminStationController::class,'store'])->name('stations.store');
        Route::get('stations/edit/{id}', [AdminStationController::class,'edit'])->name('stations.edit');
        Route::put('stations/update/{id}', [AdminStationController::class,'update'])->name('stations.update');
        Route::delete('stations/delete/{id}', [AdminStationController::class,'destroy'])->name('stations.destroy');

        // Reservations CRUD
        Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::put('reservations/{id}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.updateStatus');

        // Users CRUD
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('users/{id}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::post('users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
        Route::put('users/{id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('users/{id}', [AdminUserController::class, 'destroy'])->name('users.delete');

         Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');

         
   
Route::get('/sessions', [AdminSessionController::class, 'index'])->name('sessions.index');

 Route::get('reviews', [AdminReviewController::class,'index'])->name('reviews.index');
        Route::delete('reviews/{id}', [AdminReviewController::class,'destroy'])->name('reviews.destroy');

});

        
    

require __DIR__.'/auth.php';
