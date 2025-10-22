<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

Route::middleware('isAdmin')->group(function () {
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']);
});

Route::middleware('isCustomer')->group(function () {
    Route::post('/transaksi', [TransaksiController::class, 'store']);
    Route::put('/transaksi/{id}', [TransaksiController::class, 'update']);
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show']);
});
