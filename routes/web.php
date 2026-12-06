<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProducerProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TraceVerteController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    $user = request()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->isAdmin()) {
        return redirect('/admin/dashboard');
    }

    if ($user->isProducteur()) {
        return redirect('/producteur/dashboard');
    }

    return redirect('/dashboard');
})->middleware(['auth', 'verified'])->name('home.redirect');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'consumer'])
        ->middleware('role:consommateur')
        ->name('dashboard.consumer');

    Route::get('/producteur/dashboard', [DashboardController::class, 'producer'])
        ->middleware('role:producteur')
        ->name('dashboard.producer');

    Route::delete('/producteur/products/{product}', [ProducerProductController::class, 'destroy'])
        ->middleware('role:producteur')
        ->name('producer.products.destroy');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])
        ->middleware('role:admin')
        ->name('admin.users.role');

    Route::patch('/admin/users/{user}/approve', [AdminUserController::class, 'approveProducer'])
        ->middleware('role:admin')
        ->name('admin.users.approve');

    Route::patch('/admin/users/{user}/reject', [AdminUserController::class, 'rejectProducer'])
        ->middleware('role:admin')
        ->name('admin.users.reject');

    Route::patch('/admin/users/{user}/suspension', [AdminUserController::class, 'toggleSuspension'])
        ->middleware('role:admin')
        ->name('admin.users.suspension');
});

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
