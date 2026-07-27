<?php

use App\Http\Controllers\front\HomeController;
use App\Http\Controllers\front\PostController as FrontPostController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('front.index');
Route::get('/about', [HomeController::class, 'about'])->name('front.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('front.contact');
Route::post('/send', [HomeController::class, 'send'])->name('front.send');
Route::get('Search', [FrontPostController::class, 'Search'])->name('front.search');


Route::middleware('auth')->group(function () {

    Route::get('showone/{id}', [PostController::class, 'showone'])->name('showone');

    Route::get('index', [PostController::class, 'index'])->name('index');

    Route::get('create', [PostController::class, 'create'])->name('create');

    Route::get('export', [PostController::class, 'export'])->name('export');

    Route::post('store', [PostController::class, 'store'])->name('store');

    Route::get('edit/{id}', [PostController::class, 'edit'])->name('edit');

    Route::put('update/{id}', [PostController::class, 'update'])->name('update');

    Route::delete('delete/{id}', [PostController::class, 'delete'])->name('delete');

    Route::resource('users', UserController::class);

    Route::get('posts/{id}', [UserController::class, 'posts'])->name('posts');

    Route::resource('tags', TagController::class);
}); // ← missing closing


Route::get('edit', [SettingController::class, 'edit'])->name('settings.edit');

Route::put('update', [SettingController::class, 'update'])->name('settings.update');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
