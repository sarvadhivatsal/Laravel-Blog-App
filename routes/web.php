<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\CommentController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [WelcomeController::class, 'index'])->name('home');

// Authentication
Route::get('/register', [RegisterController::class, 'openregister'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [RegisterController::class, 'login'])->name('login');
Route::post('/login', [RegisterController::class, 'storelogin'])->name('login.store');

Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');

// Dashboards
Route::middleware(['auth', 'admin'])->get('/admindashboard', [BlogController::class, 'admindashboard'])->name('admindashboard');
Route::middleware(['auth'])->get('/userdashboard', [BlogController::class, 'userdashboard'])->name('userdashboard');

// Blog CRUD
Route::middleware(['auth'])->group(function () {
    Route::get('/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/update/{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('/delete/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');
});
Route::get('/blogs/{id}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/blogs/{blogid}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');