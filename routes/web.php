<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
});

#INSERT DATA TO DATABASE
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');

#RETRIEVE DATA FROM DATABASE
#SAME PAGE AS WELCOME PAGE
Route::get('/', [ProductController::class, 'index']);

#DELETE DATA FROM DATABASE & UPDATE DATA FROM DATABASE
Route::resource('products', ProductController::class);


