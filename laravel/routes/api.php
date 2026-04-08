<?php

use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;

// Postman 用購入API。認証は Basic / Bearer や API キーで拡張可能。
Route::post('/purchase/{id}', [PurchaseController::class, 'storeApi'])->name('api.purchase.store');
