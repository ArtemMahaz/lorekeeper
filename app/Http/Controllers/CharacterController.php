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
    public function create()
    {
        return view('characters.create');
    }

    public function store(Request $request)
    {
        // 1. Валідуємо дані (Laravel сам перевірить, чи заповнене ім'я)
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'alias'      => 'nullable|string|max:255',
            'status'     => 'required|in:alive,deceased,missing,unknown',
            'biography'  => 'nullable|string',
        ]);

        // 2. Зберігаємо в базу
        Character::create($validated);

        // 3. Повертаємо користувача назад на список персонажів
        return redirect('/characters');
    }
    public function edit(Character $character)
    {
        return view('characters.edit', compact('character'));
    }

    public function update(Request $request, Character $character)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'alias'      => 'nullable|string|max:255',
            'status'     => 'required|in:alive,deceased,missing,unknown',
            'biography'  => 'nullable|string',
        ]);

        $character->update($validated);
        return redirect('/characters');
    }

    public function destroy(Character $character)
    {
        $character->delete();
        return redirect('/characters');
    }
}
