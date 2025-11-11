<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InfoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [InfoController::class, 'home'])->name('home');
Route::get('/extreme', [InfoController::class, 'extreme'])->name('extreme');
Route::get('/extreme/corruption', [InfoController::class, 'corruption'])->name('extreme.corruption');
Route::get('/extreme/criminal', [InfoController::class, 'criminal'])->name('extreme.criminal');
Route::get('/extreme/non-criminal', [InfoController::class, 'nonCriminal'])->name('extreme.non-criminal');
Route::get('/high', [InfoController::class, 'high'])->name('high');
Route::get('/major', [InfoController::class, 'major'])->name('major');
Route::get('/minor-high', [InfoController::class, 'minorHigh'])->name('minor-high');
Route::get('/minor-low', [InfoController::class, 'minorLow'])->name('minor-low');
Route::get('/penalty', [InfoController::class, 'penalty'])->name('penalty');