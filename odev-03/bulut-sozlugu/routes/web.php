<?php

use App\Http\Controllers\DictionaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DictionaryController::class, 'index'])->name('home');
Route::get('/sozluk/{slug}', [DictionaryController::class, 'show'])->name('service');
