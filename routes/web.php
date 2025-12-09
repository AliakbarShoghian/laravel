<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\indexController;
use \App\Http\Controllers\ShowRequestController;

Route::get('/', [indexController::class, 'index'])->name('requests.index');
Route::post('/create', [indexController::class, 'create'])->name('requests.store');
Route::get('/request', [ShowRequestController::class , 'index'])->name('Show.index');
