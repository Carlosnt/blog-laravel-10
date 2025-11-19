<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UploadImageController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::group(['as' => 'admin.','prefix'=> 'admin'], function() {

    Route::middleware('auth')->group(function () {
        Route::get("/dashboard", [DashboardController::class,'index'])->name('dashboard');
        Route::resource('/categories', CategoryController::class);
        Route::resource('/subcategories', SubcategoryController::class);
        Route::get('/get-subcategories/{id}', [PostController::class, 'getSubcategories'])->name('get-subcategories');
        Route::resource('/posts', PostController::class);
        Route::resource('/users', UserController::class);
        Route::post('/image-upload', [UploadImageController::class, 'uploadImage'])->name('image.upload');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';
