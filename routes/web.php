<?php

use Illuminate\Support\Facades\Route;

\Auth::routes();

Route::get('/', [App\Http\Controllers\TravelController::class, 'index'])->name('home');
Route::get('/create', [App\Http\Controllers\TravelController::class, 'create']);
Route::post('/travels', [App\Http\Controllers\TravelController::class, 'store'])->name('travels.store');
