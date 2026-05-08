<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return view('welcome');
});

// Tự động tạo các route: index, create, store, show, edit, update, destroy
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::resource('orders', OrderController::class);
Route::resource('blogs', BlogController::class);
