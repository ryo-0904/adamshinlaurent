<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\CartsController;
use App\Http\Controllers\User\ContactsController;
use App\Http\Controllers\User\TopController;
use App\Http\Controllers\User\ItemsController;
use App\Http\Controllers\User\OrdersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Cms\ItemsController as CmsItemsController;
use App\Http\Controllers\Cms\OrdersController as CmsOrdersController;
use App\Http\Controllers\Cms\TopController as CmsTopController;;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // ===== プロフィール =====
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // ===== カート =====
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartsController::class, 'index'])->name('index');
        Route::post('/', [CartsController::class, 'store'])->name('store');
        Route::patch('/{cart}', [CartsController::class, 'update'])->name('update');
        Route::delete('/{cart}', [CartsController::class, 'destroy'])->name('destroy');
    });

    // ===== 注文関連 =====
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/confirm', [OrdersController::class, 'confirm'])->name('confirm');
        Route::post('/store', [OrdersController::class, 'store'])->name('store');
        Route::get('/complete', [OrdersController::class, 'complete'])->name('complete');
    });

});

Route::get('/', [TopController::class, 'index'])->name('top');
Route::prefix('items')->name('items.')->group(function () {
    Route::get('/', [ItemsController::class, 'index'])->name('index');
    Route::get('/{id}', [ItemsController::class, 'show'])->name('show');
});

Route::prefix('contacts')->name('contacts.')->group(function () {
    Route::get('/', [ContactsController::class, 'show'])->name('show');
    Route::post('/confirm', [ContactsController::class, 'confirm'])->name('confirm');
    Route::post('/send', [ContactsController::class, 'send'])->name('send');
});




Route::prefix('cms')->name('cms.')->group(function () {

    // ===== cmsトップ画面 =====
    Route::get('/', [CmsTopController::class, 'index'])->name('top');

    // ===== cms商品画面 =====
    Route::prefix('items')->name('items.')->group(function () {
        Route::get('/', [CmsItemsController::class, 'index'])->name('index');
        Route::get('/create', [CmsItemsController::class, 'create'])->name('create');
        Route::post('/', [CmsItemsController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CmsItemsController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CmsItemsController::class, 'update'])->name('update');
        Route::delete('/{id}', [CmsItemsController::class, 'destroy'])->name('destroy');
    });

    // ===== cms商品画面 =====
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [CmsOrdersController::class, 'index'])->name('index');
        Route::get('/{order}/edit', [CmsOrdersController::class, 'edit'])->name('edit');
        Route::put('/{order}', [CmsOrdersController::class, 'update'])->name('update');
    });

});




require __DIR__.'/auth.php';
