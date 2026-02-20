<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register',[AuthController::class, "register"]);
Route::post('/login',[AuthController::class,"login"]);


Route::post("/profile",[AuthController::class,"profile"])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function(){

    Route::get('/dashboard',[ProfileController::class,'index']);
    Route::post('/logout',[AuthController::class,"logout"]);

});

Route::apiResource('/todo',TodoController::class);
Route::apiResource('/todo',TodoController::class);
Route::apiResource('/todo',TodoController::class);
Route::apiResource('/todo',TodoController::class);
Route::apiResource('/todo',TodoController::class);