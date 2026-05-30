<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SMSController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController; 
Use App\Http\Controllers\NotificationController; 

/*
=====================================================
HOME
=====================================================
*/
Route::view('/', 'welcome')->name('home');

/*
=====================================================
NOTIFICATIONS
=====================================================
*/
Route::middleware('auth')->group(function () {
    Route::get('/notifications',       [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',  [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

// routes/web.php
Route::post('/notifications/{id}/reply', [NotificationController::class, 'reply'])->name('notifications.reply');


/*
=====================================================
PUBLIC MARKETPLACE
=====================================================
*/
Route::get('/browse', [ProductController::class, 'browse'])->name('browse');


Route::post('/contact-farmer', [App\Http\Controllers\ContactController::class, 'send'])
    ->name('contact.farmer')
    ->middleware('auth');


/*
=====================================================
SMS SYSTEM
=====================================================
*/

// REAL Africa's Talking endpoint
Route::post('/sms/callback', [SMSController::class, 'handle']);

Route::get('/sms/callback', function () {
    return 'SMS endpoint is active (POST only).';
});

// SMS TEST SIMULATOR (WEB TOOL)
Route::get('/sms/test', function () {
    return view('sms-test');
});

// routes/web.php
Route::post('/sms/test', [SMSController::class, 'handle']);

Route::post('/sms/test', [SMSController::class, 'simulate']);

// Alias simulator route (optional)
Route::get('/sms/simulator', function () {
    return view('sms-test');
});
Route::post('/sms/test', [App\Http\Controllers\SMSController::class, 'handle']);

// Africa's Talking will POST incoming SMS here
Route::post('/sms/incoming', [App\Http\Controllers\SMSController::class, 'handle']);

Route::post('/sms/simulator', [SMSController::class, 'simulate']);

/*
=====================================================
AUTH (REGISTER / LOGIN)
=====================================================
*/
Route::middleware('guest')->group(function () {

    Route::get('/register', function () {
        return view('pages.auth.register');
    })->name('register');

    Route::post('/register', [UserController::class, 'store']);

    Route::get('/login', function () {
        return view('pages.auth.login');
    })->name('login');

    Route::post('/login', [UserController::class, 'login']);
});

/*
=====================================================
DASHBOARD
=====================================================
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

/*
=====================================================
SETTINGS ROUTES
=====================================================
*/
require __DIR__ . '/settings.php';