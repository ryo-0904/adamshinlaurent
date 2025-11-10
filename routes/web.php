<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\CartsController;
use App\Http\Controllers\User\TopController;
use App\Http\Controllers\User\ItemsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Cms\TopController as CmsTopController;;
use App\Http\Controllers\Cms\ItemsController as CmsItemsController;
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
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/', [App\Http\Controllers\User\TopController::class, 'index'])->name('top');
Route::prefix('items')->name('items.')->group(function () {
    Route::get('/', [ItemsController::class, 'index'])->name('index');
    Route::get('/{id}', [ItemsController::class, 'show'])->name('show');
});
Route::middleware(['auth'])->group(function () {
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartsController::class, 'index'])->name('index');
        Route::post('/', [CartsController::class, 'store'])->name('store');
        Route::patch('/{cart}', [CartsController::class, 'update'])->name('update');
        Route::delete('/{cart}', [CartsController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('cms')->name('cms.')->group(function () {
    Route::get('/', [CmsTopController::class, 'index'])->name('cms.top');
    Route::prefix('items')->name('items.')->group(function () {
        Route::get('/', [CmsItemsController::class, 'index'])->name('index');
        Route::get('/create', [CmsItemsController::class, 'create'])->name('create');
        Route::post('/', [CmsItemsController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CmsItemsController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CmsItemsController::class, 'update'])->name('update');
        Route::delete('/{id}', [CmsItemsController::class, 'destroy'])->name('destroy');
    });
});




require __DIR__.'/auth.php';
