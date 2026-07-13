<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [\App\Http\Controllers\AiController::class, 'ai'])->name('ai');
Route::get('/ai', [\App\Http\Controllers\AiController::class, 'ai'])->name('ai');
Route::post('/ai_proses', [\App\Http\Controllers\AiController::class, 'ai_proses'])->name('ai_proses');
Route::post('/video_upload', [\App\Http\Controllers\AiController::class, 'video_upload'])->name('video_upload');

Route::get('/chatgpt', [\App\Http\Controllers\AiController::class, 'chatgpt'])->name('chatgpt');
Route::post('/chatgpt_proses', [\App\Http\Controllers\AiController::class, 'chatgpt_proses'])->name('chatgpt_proses');

Route::get('/room', [\App\Http\Controllers\RoomController::class, 'room'])->name('room');
Route::get('/rooms/{room}', [\App\Http\Controllers\RoomController::class, 'rooms'])->name('rooms');