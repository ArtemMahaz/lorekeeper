<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

Route::get('/', function () {
    return view('welcome');
});

// Маршрут для персонажів:
Route::get('/characters', [CharacterController::class, 'index']);
