<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;


Route::get('/', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/transactions', function () {
  return redirect()->route('transactions.index');
});
Route::resource('transactions', TransactionController::class)->except(['index']);
