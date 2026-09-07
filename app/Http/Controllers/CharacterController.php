<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        // Беремо всіх персонажів з бази даних
        $characters = Character::all();

        // Передаємо змінну $characters у шаблон 'characters.index'
        return view('characters.index', compact('characters'));
    }
}
