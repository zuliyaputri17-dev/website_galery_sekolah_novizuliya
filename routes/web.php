<?php

use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoCommentController;
use App\Http\Controllers\Admin\SchoolLogoController;
use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/albums/{album}', [GalleryController::class, 'show'])->name('gallery.show');
Route::post('/photos/{photo}/like', [GalleryController::class, 'like'])
    ->middleware('throttle:30,1')
    ->name('photos.like');
Route::post('/photos/{photo}/comments', [GalleryController::class, 'comment'])
    ->middleware('throttle:15,1')
    ->name('photos.comments.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('albums', AlbumController::class)->except('show');
        Route::get('logo/edit', [SchoolLogoController::class, 'edit'])->name('logo.edit');
        Route::put('logo', [SchoolLogoController::class, 'update'])->name('logo.update');
        Route::delete('logo', [SchoolLogoController::class, 'destroy'])->name('logo.destroy');
        Route::post('albums/{album}/photos', [AlbumController::class, 'storePhotos'])->name('albums.photos.store');
        Route::delete('albums/{album}/photos/{photo}', [AlbumController::class, 'destroyPhoto'])->name('albums.photos.destroy');
        Route::get('comments', [PhotoCommentController::class, 'index'])->name('comments.index');
        Route::delete('comments/{comment}', [PhotoCommentController::class, 'destroy'])->name('comments.destroy');
    });
});
