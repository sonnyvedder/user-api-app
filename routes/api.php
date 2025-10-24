<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

//authenticated routes

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
//users
Route::apiResource('users', UserController::class)->middleware('auth:sanctum');
Route::apiResource('orders', UserController::class)->middleware('auth:sanctum');
