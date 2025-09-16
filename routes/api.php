<?php

use App\Http\Controllers\user\AdvertisementController;
use App\Http\Controllers\user\AuthController;
use App\Http\Controllers\user\CategoryController;
use App\Http\Controllers\user\CommentController;
use App\Http\Controllers\user\FeedbackController;
use App\Http\Controllers\user\OrderController;
use App\Http\Controllers\user\ProductController;
use App\Http\Controllers\user\RestaurantController;
use App\Http\Controllers\user\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('signup',[AuthController::class,'signup']);
Route::post('login',[AuthController::class,'login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('logout',[AuthController::class,'logout']);
    Route::get('categories',[CategoryController::class,'index']);
    Route::get('categories/{id}',[CategoryController::class,'show']);
    Route::get('products',[ProductController::class,'index']);
    Route::get('products/{id}',[ProductController::class,'show']);
    Route::post('products/toggleLike/{product_id}',[ProductController::class,'toggleLike']);
    Route::get('liked/products',[ProductController::class, 'likedProducts']);
    Route::get('topOrdered/products',[ProductController::class,'topOrderedProducts']);
    Route::post('evaluate/products/{id}',[ProductController::class,'evaluateProduct']);
    Route::get('restaurant/information',[RestaurantController::class,'information']);
    Route::get('restaurant/imageView',[RestaurantController::class,'imageView']);
    Route::post('orders',[OrderController::class,'store']);
    Route::get('orders',[OrderController::class,'index']);
    Route::get('orders/{id}',[OrderController::class,'show']);
    Route::get('advertisements',[AdvertisementController::class,'index']);
    Route::get('user',[UserController::class,'show']);
    Route::post('user/update',[UserController::class, 'update']);
    Route::post('user/reset-password',[UserController::class, 'resetPassword']);
    Route::post('comments',[CommentController::class,'store']);
    Route::get('comments/{product_id}',[CommentController::class,'index']);
    Route::post('feedbacks',[FeedbackController::class,'store']);
    Route::get('feedbacks',[FeedbackController::class,'index']);


});
