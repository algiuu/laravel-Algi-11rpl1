<?php

use Illuminate\Support\Facades\Route;
// pakai controller product
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

// rute CRUD untuk product
Route::resource('/products', ProductController::class);
Route::resource('/siswas', SiswaController::class);
