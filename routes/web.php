<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController; // Đã thêm dòng này

// Trang chủ & Danh mục
Route::get('/', [BookController::class, 'index']);
Route::get('/book/{id}', [BookController::class, 'show'])->name('books.show');
Route::get('/category/{id}', [BookController::class, 'category'])->name('books.category');

// Giỏ hàng
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Quản trị (Admin)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/books', [AdminController::class, 'index'])->name('admin.books');
    Route::get('/books/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/books/store', [AdminController::class, 'store'])->name('admin.store');
    Route::post('/books/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
});
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');