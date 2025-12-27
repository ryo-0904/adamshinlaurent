<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\User\CartsController;
use App\Http\Controllers\Api\User\ContactsController;
use App\Http\Controllers\Api\User\TopController;
use App\Http\Controllers\Api\User\ItemsController;
use App\Http\Controllers\Api\User\OrdersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\Cms\ItemsController as CmsItemsController;
use App\Http\Controllers\Api\Cms\OrdersController as CmsOrdersController;
use App\Http\Controllers\Api\Cms\TopController as CmsTopController;;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('cms')->group(function () {
    Route::apiResource('items', CmsItemsController::class);
    Route::apiResource('orders', CmsOrdersController::class);
    // Route::apiResource('orders', CmsOrdersController::class)->only(['index', 'show', 'update']);
    // Route::get('orders-statuses', [OrdersController::class, 'statuses']);
    Route::apiResource('top', CmsTopController::class);
});

Route::prefix('user')->group(function () {
    Route::get('items', [ItemsController::class, 'index']);
    Route::get('items/{id}', [ItemsController::class, 'show']);
    Route::get('top', [TopController::class, 'index']);
    Route::post('contacts/confirm', [ContactsController::class, 'confirm'])
        ->middleware('throttle:10,1');
    Route::post('contacts/send', [ContactsController::class, 'send'])
        ->middleware('throttle:10,1');
});

Route::prefix('user')->middleware('auth:sanctum')->group(function () {
    Route::get('carts', [CartsController::class, 'index']);
    Route::post('carts', [CartsController::class, 'store']);
    Route::patch('carts/{cart}', [CartsController::class, 'update']);
    Route::delete('carts/{cart}', [CartsController::class, 'destroy']);
    Route::get('orders/confirm', [OrdersController::class, 'confirm']);
    Route::post('orders', [OrdersController::class, 'store']);
    Route::get('orders/{order}', [OrdersController::class, 'show']); 
});

