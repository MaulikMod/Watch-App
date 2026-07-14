<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [UsersController::class, 'home']);

Route::get('/admin',[UsersController::class,'admin']);

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/cart', function () {
    return view('cart');
});

Route::get('/users', [UsersController::class, 'getAllUser']);

Route::resource("/category", CategoryController::class);

Route::get('/register', [UsersController::class, 'index']);

Route::get('/login', [UsersController::class, 'index1']);

Route::post('/register_user', [UsersController::class, 'register']);

Route::post('/login_user', [UsersController::class, 'login']);

Route::get('/more/{id}', [UsersController::class, 'more']);

Route::resource('product', ProductController::class);

Route::get('/cart', [CartController::class, 'getCartItem']);

Route::get('/minus/{id}', [CartController::class, 'minus']);

Route::get('/plus/{id}', [CartController::class, 'plus']);

Route::get('/confirm', [CartController::class, 'confirm']);

Route::get('/remove/{id}', [CartController::class, 'removeCart']);

Route::get('/addcart/{id}', [CartController::class, 'addtocart']);

Route::get('/shop',[UsersController::class,'shop']);
Route::get('/shop1/{id}',[UsersController::class,'shop1']);

Route::post('/search',[UsersController::class,'search']);

Route::get('/adminorders',[UsersController::class,'dispOrders']);