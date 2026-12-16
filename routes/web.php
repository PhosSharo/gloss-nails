<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index']);
Route::post('/chat', ChatController::class);
