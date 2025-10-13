<?php

use Illuminate\Support\Facades\Route;

\Auth::routes();

Route::get('/', [App\Http\Controllers\TravelController::class, 'index'])->name('home');
Route::get('/create', [App\Http\Controllers\TravelController::class, 'create']);
Route::post('/travels', [App\Http\Controllers\TravelController::class, 'store'])->name('travels.store');
Route::get('/travels/{travel}', [App\Http\Controllers\TravelController::class, 'show'])->name('travels.show');
Route::get('/travels/{travel}/edit', [App\Http\Controllers\TravelController::class, 'edit'])->name('travels.edit');
Route::put('/travels/{travel}', [App\Http\Controllers\TravelController::class, 'update'])->name('travels.update');
