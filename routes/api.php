<?php

use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

    Route::get('/allproduct', [ProductController::class, 'index']);
    Route::get('/oneproduct/{id}', [ProductController::class, 'show']);
    Route::post('/deleteproduct', [ProductController::class, 'delete']);
    Route::post('/createproduct', [ProductController::class, 'store']);
    Route::post('/editproduct', [ProductController::class, 'update']);

    Route::get('/alluser', [UserController::class, 'index']);
    Route::get('/oneuser/{id}', [UserController::class, 'show']);
    Route::post('/deleteuser', [UserController::class, 'delete']);
    Route::post('/createuser', [UserController::class, 'store']);
    Route::post('/edituser', [UserController::class, 'update']);


    Route::get('/allorder', [OrderController::class, 'index']);
    Route::get('/oneorder/{id}', [OrderController::class, 'show']);


