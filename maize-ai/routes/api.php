<?php

use App\Http\Controllers\MaizeAIController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;

Route::prefix('maize')
    ->middleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
    ])
    ->group(function () {
        Route::post('/ask', [MaizeAIController::class, 'ask'])
            ->middleware('throttle:10,1')
            ->name('maize.ask');

        Route::get('/conversations', [MaizeAIController::class, 'conversations'])
            ->middleware('throttle:60,1')
            ->name('maize.conversations');

        Route::get('/conversations/{uuid}', [MaizeAIController::class, 'history'])
            ->middleware('throttle:60,1')
            ->whereUuid('uuid')
            ->name('maize.conversations.show');

        Route::delete('/conversations/{uuid}', [MaizeAIController::class, 'destroy'])
            ->middleware('throttle:30,1')
            ->whereUuid('uuid')
            ->name('maize.conversations.destroy');

        Route::get('/history/{uuid?}', [MaizeAIController::class, 'history'])
            ->middleware('throttle:60,1')
            ->whereUuid('uuid')
            ->name('maize.history');

        Route::post('/new', [MaizeAIController::class, 'newChat'])
            ->middleware('throttle:60,1')
            ->name('maize.new');
    });
