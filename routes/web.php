<?php

use App\Http\Controllers\CvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/countries', [PageController::class, 'countries'])->name('countries');
Route::get('/steps', [PageController::class, 'steps'])->name('steps');
Route::get('/why-us', [PageController::class, 'whyUs'])->name('why-us');
Route::get('/cvs', [CvController::class, 'index'])->name('cvs');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('orders.store');
