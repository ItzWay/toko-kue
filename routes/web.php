<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu/{product}', [HomeController::class, 'product'])->name('product.show');
Route::get('/artikel/{slug}', [HomeController::class, 'article'])->name('article.show');
Route::get('/storage/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('storage.file');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except('show');
    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('galleries', GalleryController::class)->except('show')
        ->parameters(['galleries' => 'gallery']);

    Route::get('/profil', [CompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [CompanyProfileController::class, 'update'])->name('profile.update');

    Route::get('/laporan/produk', [ReportController::class, 'products'])->name('reports.products');
});
