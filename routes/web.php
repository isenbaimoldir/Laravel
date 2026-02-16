<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function() {
    return view('child');
});

Route::get('/my-data', [MyController::class, 'index']);