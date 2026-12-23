<?php

use App\Http\Controllers\MaizeAIController;
use Illuminate\Support\Facades\Route;

Route::prefix('maize')
    ->middleware('throttle:10,1')
    ->group(function () {
        Route::post('/ask', [MaizeAIController::class, 'ask'])->name('maize.ask');
        Route::get('/history/{uuid}', [MaizeAIController::class, 'history'])
            ->whereUuid('uuid')
            ->name('maize.history');
    });
