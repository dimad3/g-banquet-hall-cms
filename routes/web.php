<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
    ],
    function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/banketi-cenas', [HomeController::class, 'menus'])->name('menus');
        Route::get('/banketi-galerija', [HomeController::class, 'gallery'])->name('gallery');
        Route::get('/kontakti', [HomeController::class, 'contacts'])->name('contacts');
        Route::get('/privatuma-politika', [HomeController::class, 'privacyPolicy'])->name('privacy_policy');
    }
);

// Auth routes
Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// admin
Route::group(
    [
        'prefix' => 'admin',
        'middleware' => 'auth',
        'as' => 'admin.',
    ],
    function () {
        Route::get('/', [DashboardController::class, 'index'])->name('home');
        Route::resource('slider', SliderController::class)->only(['index', 'store', 'destroy']);
        Route::resource('menus', MenuController::class)->except(['create', 'show']);
        Route::resource('menu-items', MenuItemController::class)->except(['index', 'create', 'show']);
        Route::resource('gallery', GalleryController::class)->except(['create', 'show']);
        Route::resource('translations', TranslationController::class)->only(['index', 'update']);
        Route::resource('users', UserController::class)->only(['index']);
    }
);
