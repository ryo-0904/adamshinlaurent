<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\TopController;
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

Route::get('/test', function () {
    return view('cms/top');
});
Route::get('/', [App\Http\Controllers\User\TopController::class, 'index'])->name('top');
Route::get('/cms', [App\Http\Controllers\Cms\TopController::class, 'index'])->name('cms.top');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');