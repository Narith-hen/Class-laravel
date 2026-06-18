<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    // Authentication 
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('categories', CategoryController::class)->names([
        'index'   => 'api.categories.index',
        'store'   => 'api.categories.store',
        'show'    => 'api.categories.show',
        'update'  => 'api.categories.update',
        'destroy' => 'api.categories.destroy',
    ]);

    // Categories 
    Route::apiResource('categories', CategoryController::class);
});
