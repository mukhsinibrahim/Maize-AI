<?php

use App\Http\Controllers\MaizeAIController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MaizeAIController::class, 'index'])->name('home');
Route::get('/maize-ai', [MaizeAIController::class, 'index'])->name('maize.chat');
