<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MovieController;
use App\Models\Customer;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/home', function () {
//     return view('home');
// });

// Route::get('/list', function () {
//     return view('listUser');
// });
// use Illuminate\Support\Facades\Route;

//Users
Route::get('/users', [UserController::class, 'index'])->name("users.index");
Route::get('/users/{id}', [UserController::class, 'show'])
    ->name("users.show")
    ->where('id', '[0-9]+');
Route::get('/users/{username}/{email}', [UserController::class, 'getUsernameEmail'])
    ->name("users.getUsernameEmail");

//Services
Route::get('/services', [ServiceController::class, 'index'])->name("services.index");

//Category
Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::POST('categories', [CategoryController::class, 'store'])->name('categories.store');

//customers
Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');

//movies
Route::get('movies', [MovieController::class, 'index'])->name('movies.index');
