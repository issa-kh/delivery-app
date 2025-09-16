<?php

use App\Http\Controllers\admin\AdvertisementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\RestaurantController;
use App\Http\Controllers\admin\UserController;
use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/
Route::prefix('/')->middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::as('admin.')->middleware('auth:web')->group(function() {
    Route::get('/',[DashboardController::class,'create'])->name('dashboard');
    Route::get('logout',[AuthController::class,'logout'])->name('logout');
    Route::resource('products',ProductController::class);
    Route::resource('categories',CategoryController::class);
    Route::get('users',[UserController::class,'index'])->name('users.index');
    Route::resource('advertisements',AdvertisementController::class);
    Route::get('restaurant/edit',[RestaurantController::class,'edit'])->name('restaurants.edit');
    Route::post('restaurants/update-or-store',[RestaurantController::class,''])->name('restaurants.storeOrUpdate');
    Route::post('restaurants/update-or-store',[RestaurantController::class,'storeOrUpdate'])->name('restaurants.storeOrUpdate');
    Route::get('orders',[OrderController::class,'index'])->name('orders.index');
    Route::get('orders/{id}',[OrderController::class,'show'])->name('orders.show');    

});
