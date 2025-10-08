<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [MainController::class, 'home'])->name('home');
Route::get('/login', [MainController::class, 'login'])->name('login');
Route::get('/register', [MainController::class, 'register'])->name('register');
Route::post('/register/save', [AuthController::class, 'register'])->name('register.save');
Route::post('/login/check', [AuthController::class, 'login'])->name('login.check');

Route::middleware(['auth'])->group(function () {
    Route::get('/product/list', [MainController::class, 'product_list'])->name('product.list');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/product/category', [MainController::class, 'product_cat'])->name('product.cat');


    Route::post('/product/category/create', [ProductController::class, 'category_create'])->name('product.cat.create');
    Route::get('/product/category/list', [ProductController::class, 'category_list'])->name('product.cat.list');
    Route::get('/product/category/delete', [ProductController::class, 'category_delete'])->name('product.cat.delete');
    Route::get('/product/category/get', [ProductController::class, 'category_get'])->name('product.cat.get');
    Route::post('/product/category/get', [ProductController::class, 'category_update'])->name('product.cat.update');


    Route::post('/product/create', [ProductController::class, 'product_create'])->name('product.create');
    Route::get('/product/listdata', [ProductController::class, 'product_list_data'])->name('product.list.data');
    Route::get('/product/get', [ProductController::class, 'product_get'])->name('product.get.data');
    Route::post('/product/update', [ProductController::class, 'product_update'])->name('product.update');
    Route::get('/product/delete', [ProductController::class, 'product_delete'])->name('product.delete');
});
