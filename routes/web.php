<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

// 一覧
Route::middleware('auth')->group(function () {
  Route::get('/', [TransactionController::class, 'index'])->name('transactions.index');
  Route::get('/transactions', function () {
    return redirect()->route('transactions.index');
  });

  Route::resource('transactions', TransactionController::class)->except(['index']);

  // ログアウト
  Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ログイン
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');
Route::post('/register', [LoginController::class, 'register'])->name('register.store');
