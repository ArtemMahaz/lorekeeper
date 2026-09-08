<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

Route::get('/', function () {
    return view('welcome');
});

// Маршрут для персонажів:
Route::get('/characters', [CharacterController::class, 'index']);

// Показує сторінку з формою
Route::get('/characters/create', [CharacterController::class, 'create']);

// Приймає дані з форми і зберігає в базу
Route::post('/characters', [CharacterController::class, 'store']);

// Форма редагування та обробка оновлення
Route::get('/characters/{character}/edit', [CharacterController::class, 'edit']);
Route::put('/characters/{character}', [CharacterController::class, 'update']);

// Видалення
Route::delete('/characters/{character}', [CharacterController::class, 'destroy']);
