<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/how-to', [IndexController::class, 'howTo'])->name('howto');
Route::get('/list', [ListingController::class, 'index'])->name('listing');
Route::get('/ads/{id}', [ListingController::class, 'product'])->whereNumber('id')->name('product');
Route::get('/profile/{id}', [ProfileController::class, 'index'])->whereNumber('id')->name('profile.index');
Route::post('/post-ad/subcategory', [AdsController::class, 'subcategory'])
    ->middleware('throttle:60,1')
    ->name('subcategory');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [IndexController::class, 'dashboard'])->name('dashboard');
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/account', [AccountController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('account.update');

    Route::get('/post-ad', [AdsController::class, 'index'])->name('ads');
    Route::post('/post-ad/submit', [AdsController::class, 'create'])
        ->middleware('throttle:10,1')
        ->name('ads.submit');

    Route::whereNumber('id')->group(function () {
        Route::get('/post-ad/add-image/{id}', [AdsController::class, 'image'])->name('ads.image');
        Route::post('/post-ad/add-image/{id}/submit', [AdsController::class, 'upload'])
            ->middleware('throttle:20,1')
            ->name('ads.submit.image');
        Route::delete('/post-ad/delete-image/{id}', [AdsController::class, 'deleteimage'])->name('ads.image.delete');

        Route::get('/edit-ad/{id}', [AdsController::class, 'edit'])->name('ads.edit');
        Route::post('/edit-ad/submit/{id}', [AdsController::class, 'update'])->name('ads.edit.submit');
        Route::delete('/ads/{id}', [AdsController::class, 'destroy'])->name('ads.destroy');
    });

    Route::middleware('throttle:60,1')->group(function () {
        Route::post('/like', [AdsController::class, 'likes'])->name('likes');
        Route::post('/unlike', [AdsController::class, 'unlikes'])->name('unlikes');
    });
    Route::get('/mylike', [ListingController::class, 'mylikes'])->name('like.list');
});

require __DIR__ . '/auth.php';
