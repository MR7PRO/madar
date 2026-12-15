<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::post('/language', [SessionController::class, 'language'])->name('language');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::resource('members', MemberController::class)->except('destroy');
    Route::get('/subscriptions', [MemberController::class, 'subscriptions'])->name('subscriptions.index');
    Route::post('/members/{member}/subscription', [SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::post('/subscriptions/{subscription}/freeze', [SubscriptionController::class, 'freeze'])->name('subscriptions.freeze');
    Route::post('/subscriptions/{subscription}/resume', [SubscriptionController::class, 'resume'])->name('subscriptions.resume');
    Route::post('/subscriptions/{subscription}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}/renewal', [PaymentController::class, 'renewal'])->name('payments.renewal');
    Route::resource('payments', PaymentController::class)->only('index', 'show');
});
