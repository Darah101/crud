<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [LoginController::class, 'create'])->name('login');
Route::post('login', [LoginController::class, 'store'])->middleware('throttle:5,1');
Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

Route::resource('products', ProductController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('products', ProductController::class)->only(['index', 'show']);
