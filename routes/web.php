<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;

//dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

//categories routes
Route::resource('categories', CategoryController::class);

//books routes
Route::resource('books', BookController::class);

//members routes
Route::resource('members', MemberController::class);

//borrowings routes
Route::resource('borrowings', BorrowingController::class);
Route::post('borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
Route::get('members/{member}/history', [BorrowingController::class, 'history'])->name('members.history');
