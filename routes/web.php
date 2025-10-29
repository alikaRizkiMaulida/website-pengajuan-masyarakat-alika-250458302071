<?php

use App\Http\Controllers\categoryController;
use App\Http\Controllers\frontController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/index', function () {
    $nama    = 'likaaa';
    $jurusan = 'RPL';
    $asal    = 'jakarta';
    return view('index', compact('nama', 'jurusan', 'asal'));
});

Route::get('/table', function () {
    return view('table');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
    //route controller
    Route::controller(frontController::class)->group(function () {
        Route::get('/dashboard', 'indexFront')->name('dashboard.admin');
    });
    Route::controller(categoryController::class)->group(function () {
        Route::get('/category', 'indexCategory')->name('index.category');
        Route::post('/category-create', 'createCategory')->name('create.category');
        Route::put('/category-update', 'updateCategory')->name('update.category');
        Route::delete('/category-delete', 'deleteCategory')->name('delete.category');
    });

    Route::controller(userController::class)->group(function () {
        Route::get('/user', 'indexUser')->name('user.admin');
        Route::post('/user-create', 'createUser')->name('user.create');
    });
});