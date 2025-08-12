<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
})->middleware(['CheckSome', 'verified'])->name('Welcomepage');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')
->middleware(['CheckSome', 'web' , 'verified'])->name('home');
Route::middleware('auth')->group(function () {
    // Users dasnboard

    Route::get('/user/all', [UserController::class, 'all'])->name('user.all');
    Route::get('/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/edit', [UserController::class, 'update'])->name('user.update');


    // Products dashboard

    Route::get('/product/all', [ProductController::class, 'all'])->name('product.all');
    Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('Product.store');
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/edit', [ProductController::class, 'update'])->name('product.update');


   // Orders dashboard

    Route::get('/order/all', [OrderController::class, 'all'])->name('order.all');
    Route::get('/order/delete/{id}', [OrderController::class, 'delete'])->name('order.delete');









});
