<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index']);
Route::get('/katalog', [StorefrontController::class, 'catalog'])->name('storefront.catalog');
Route::post('/chat', ChatController::class);
