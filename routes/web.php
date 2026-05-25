<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KokiController;
use App\Http\Controllers\TableController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('menus', MenuController::class);

Route::resource('customers', CustomerController::class);

Route::resource('orders', OrderController::class);

Route::get(
    '/orders/proses/{id}',
    [OrderController::class, 'proses']
);

Route::get(
    '/orders/siap/{id}',
    [OrderController::class, 'siap']
);

Route::get(
    '/orders/antar/{id}',
    [OrderController::class, 'antar']
);

Route::get(
    '/orders/selesai/{id}',
    [OrderController::class, 'selesai']
);
Route::resource('kokis', KokiController::class);

Route::get(
    '/tables',
    [TableController::class, 'index']
);