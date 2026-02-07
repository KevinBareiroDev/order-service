<?php

use App\Http\Controllers\OrderWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/orders', [OrderWebController::class, 'index'])->name('orders.index');
