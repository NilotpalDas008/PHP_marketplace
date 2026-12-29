<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'index'])->name('home');

// Only for visitors who are not logged in
Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Only for logged-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/my-listings', [ListingController::class, 'mine'])->name('listings.mine');
    // create, store, edit, update, destroy
    Route::resource('listings', ListingController::class)->except('index', 'show');
});

// Public pages
Route::get('/listings/{listing}', [ListingController::class, 'show'])->whereNumber('listing')->name('listings.show');
Route::get('/category/{category:slug}', [ListingController::class, 'category'])->name('category');
Route::get('/city/{city:slug}', [ListingController::class, 'city'])->name('city');
Route::get('/city/{city:slug}/{category:slug}', [ListingController::class, 'cityCategory'])
    ->withoutScopedBindings()->name('city.category');