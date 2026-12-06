<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TraceVerteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TraceVerteController::class, 'index'])->name('home');

Route::prefix('api')->group(function () {
    Route::get('/products', [TraceVerteController::class, 'listProducts']);
    Route::get('/products/{codeOrSlug}', [TraceVerteController::class, 'showProduct']);
    Route::post('/products', [TraceVerteController::class, 'storeProduct']);

    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/demo', [AuthController::class, 'demo']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
