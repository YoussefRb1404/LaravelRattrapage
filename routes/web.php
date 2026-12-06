<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtapeController;
use App\Http\Controllers\GreenwashingController;
use App\Http\Controllers\ProducerProductController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProduitExportController;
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

    Route::get('/admin/greenwashing', [GreenwashingController::class, 'adminIndex'])
        ->middleware('role:admin')
        ->name('admin.greenwashing');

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

Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
Route::get('/produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');
Route::get('/produits/{produit}/pdf', [ProduitExportController::class, 'pdf'])->name('produits.pdf');

Route::middleware(['auth', 'verified', 'role:admin,producteur'])->group(function () {
    Route::get('/gestion/produits', [ProduitController::class, 'index'])->name('produits.manage');
    Route::get('/gestion/produits/create', [ProduitController::class, 'create'])->name('produits.create');
    Route::post('/gestion/produits/generer-description', [ProduitController::class, 'genererDescription'])
        ->middleware('throttle:5,1')
        ->name('produits.generer-description');
    Route::post('/gestion/produits', [ProduitController::class, 'store'])->name('produits.store');
    Route::get('/gestion/produits/{produit}/edit', [ProduitController::class, 'edit'])->name('produits.edit');
    Route::match(['put', 'patch'], '/gestion/produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
    Route::delete('/gestion/produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy');
    Route::get('/gestion/produits/{produit}/qrcode', [ProduitExportController::class, 'qrcode'])->name('produits.qrcode');
    Route::post('/gestion/produits/{produit}/analyser-greenwashing', [GreenwashingController::class, 'analyser'])->name('produits.greenwashing');

    // Gestion imbriquée des étapes de traçabilité (shallow) et réordonnancement
    Route::get('/etapes', [EtapeController::class, 'globalIndex'])
        ->middleware('role:admin')
        ->name('etapes.index');
    Route::get('/etapes/create', [EtapeController::class, 'create'])->name('etapes.create');
    Route::post('/etapes', [EtapeController::class, 'store'])->name('etapes.store');
    Route::resource('produits.etapes', EtapeController::class)->shallow()->except(['show']);
    Route::patch('/etapes/{etape}/move', [EtapeController::class, 'move'])->name('etapes.move');
    Route::patch('/produits/{produit}/etapes/reorder', [EtapeController::class, 'reorder'])->name('produits.etapes.reorder');
});

Route::post('/chat', ChatController::class)
    ->middleware('throttle:5,1')
    ->name('chat.send');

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
