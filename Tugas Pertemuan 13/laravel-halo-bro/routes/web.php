<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Closure routes from the PBKK Laravel lecture slides and the ID Laravel Halo Bro tutorial
Route::get('/helo', function () {
    return 'Hello World';
})->name('route.helo');

Route::get('/halo', function () {
    return 'Halo, bro';
})->name('route.halo');

// Controller + Blade View routes
Route::get('/hello', [WelcomeController::class, 'beriSalam'])->name('controller.hello');
Route::get('/halo-juga', [SiteController::class, 'haloJuga'])->name('controller.halo_juga');

// Model + Controller + View demo from lecture slides
Route::get('/product/display', [ProductController::class, 'showAll'])->name('product.display');
