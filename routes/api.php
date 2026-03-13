<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (){

    Route::post('/register', [AuthController::class, 'register'])->name ('register');

    Route::post('/login', [AuthController::class, 'login'])->name('login');

});

Route::middleware('auth:sanctum')->prefix('pos')->group(function(){

    //CATEGORY
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::post('/categories', [CategoryController::class,'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
    //PRODUCTS
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class,'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    //ORDERS
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class,'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
    //ORDER ITEMS
    Route::post('/order-items', [OrderItemController::class,'store']);
    Route::delete('/order-items/{id}', [OrderItemController::class, 'destroy']);
});

Route::get('/product/{id?}', function($id = null){
    return $id;


});



