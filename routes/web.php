<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Customer Warmindo
|--------------------------------------------------------------------------
*/
Route::get('/customers', [CustomerController::class, 'index']);
Route::post('/customers/store', [CustomerController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Menu Warmindo
|--------------------------------------------------------------------------
*/
Route::get('/menus', [MenuController::class, 'index']);
Route::post('/menus/store', [MenuController::class, 'store']);
Route::post('/menus/diskon-sustainable/{id}', [MenuController::class, 'aktifkanDiskonSustainable']);

/*
|--------------------------------------------------------------------------
| Pesanan
|--------------------------------------------------------------------------
*/
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders/store', [OrderController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Admin Warmindo
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/order/{id}/status-pembayaran', [AdminController::class, 'updateStatusPembayaran']);
Route::get('/report', [AdminController::class, 'report']);