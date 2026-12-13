<?php

use App\Http\Controllers\CharacterController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Маршрут для персонажів:
Route::get('/characters', [CharacterController::class, 'index']);

// Показує сторінку з формою персонажа
Route::get('/characters/create', [CharacterController::class, 'create']);

// Приймає дані з форми і зберігає в базу персонажів
Route::post('/characters', [CharacterController::class, 'store']);

// Сторінка персонажа
Route::get('/characters/{character}', [CharacterController::class, 'show']);

// Форма редагування та обробка оновлення персонажа
Route::get('/characters/{character}/edit', [CharacterController::class, 'edit']);
Route::put('/characters/{character}', [CharacterController::class, 'update']);

// Видалення персонажа
Route::delete('/characters/{character}', [CharacterController::class, 'destroy']);

Route::get('/locations', [LocationController::class, 'index']);
Route::get('/locations/create', [LocationController::class, 'create']);
Route::post('/locations', [LocationController::class, 'store']);
Route::get('/locations/{location}', [LocationController::class, 'show']);
Route::get('/locations/{location}/edit', [LocationController::class, 'edit']);
Route::put('/locations/{location}', [LocationController::class, 'update']);
Route::delete('/locations/{location}', [LocationController::class, 'destroy']);
