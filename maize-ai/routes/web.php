<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('maize.chat');
})->name('home');

Route::get('/maize-ai', function () {
    return view('maize.chat');
})->name('maize.chat');
