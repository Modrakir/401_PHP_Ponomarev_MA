<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

Route::get('/',             [GameController::class, 'index'])->name('home');
Route::post('/game/start',  [GameController::class, 'start'])->name('game.start');
Route::post('/game/answer', [GameController::class, 'answer'])->name('game.answer');
Route::get('/history',      [GameController::class, 'history'])->name('history');
