<?php

use App\Http\Controllers\authcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalamController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/register', [authcontroller::class, 'register']);

Route::post('/login', [authcontroller::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [authcontroller::class, 'logout']);


Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('products', ProductController::class);

    // Route::post('/salam',[SalamController::class,'salam']);
    Route::middleware('auth:sanctum')->post('/khaoula', [Salamcontroller::class, 'salam']);

});
// PROTECTED ROUTES
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
