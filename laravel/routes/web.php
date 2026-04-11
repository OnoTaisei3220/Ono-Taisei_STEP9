<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ExhibitedProductController;
use App\Http\Controllers\AccountEditController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// 商品一覧・詳細（未ログインも閲覧可）
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// お問い合わせ（ゲスト可）
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage.index');

    Route::post('/products/{id}/like', [ProductController::class, 'toggleLike'])->name('products.like');

    Route::get('/purchase/{id}', [PurchaseController::class, 'index'])->name('purchase.index');
    Route::post('/purchase/{id}', [PurchaseController::class, 'store'])->name('purchase.store');

    Route::get('/my/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/my/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/my/products/{id}', [ExhibitedProductController::class, 'show'])->name('exhibited.show');
    Route::get('/my/products/{id}/edit', [ExhibitedProductController::class, 'edit'])->name('exhibited.edit');
    Route::put('/my/products/{id}', [ExhibitedProductController::class, 'update'])->name('exhibited.update');
    Route::delete('/my/products/{id}', [ExhibitedProductController::class, 'destroy'])->name('exhibited.destroy');

    Route::get('/account/edit', [AccountEditController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountEditController::class, 'update'])->name('account.update');
});

require __DIR__.'/auth.php';
