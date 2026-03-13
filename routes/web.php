<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function() {
    return view('child');
});

// applying to a single route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('check.account');

// applying to a group of routes
Route::middleware(['auth', 'check.account'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit']);
    Route::get('/settings', [SettingsController::class, 'index']);
});

Route::get('/my-data', [MyController::class, 'index']);