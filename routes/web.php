<?php

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ToolsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
    Route::get('/tools', [ToolsController::class, 'index'])->name('tools.index');
    Route::get('/api/tools', [ToolsController::class, 'data'])->name('tools.data');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::middleware('can:access-admin')->group(function () {
        Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoriesController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoriesController::class, 'destroy'])->name('categories.destroy');
        Route::post('/tools', [ToolsController::class, 'store'])->name('tools.store');
        Route::put('/tools/{tool}', [ToolsController::class, 'update'])->name('tools.update');
        Route::delete('/tools/{tool}', [ToolsController::class, 'destroy'])->name('tools.destroy');
        Route::view('/admin', 'dashboard', ['adminArea' => true])->name('admin');
    });
});
