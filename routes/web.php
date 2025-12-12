<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [\App\Http\Controllers\AiController::class, 'ai'])->name('ai');
Route::get('/ai', [\App\Http\Controllers\AiController::class, 'ai'])->name('ai');
Route::post('/ai_proses', [\App\Http\Controllers\AiController::class, 'ai_proses'])->name('ai_proses');
    