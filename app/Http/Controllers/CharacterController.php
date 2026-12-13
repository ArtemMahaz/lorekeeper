<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Location;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CharacterController extends Controller
{
    public function index()
    {
        return Inertia::render('Characters/Index', [
            'characters' => Character::with('locations')->latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Characters/Create');
    }

    public function store(Request $request)
    {
        // 1. Валідуємо дані (Laravel сам перевірить, чи заповнене ім'я)
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'alias' => 'nullable|string|max:255',
            'status' => 'required|in:alive,deceased,missing,unknown',
            'biography' => 'nullable|string',
        ]);

        // 2. Зберігаємо в базу
        Character::create($validated);

        // 3. Повертаємо користувача назад на список персонажів
        return redirect('/characters');
    }

    public function show(Character $character): Response
    {
        return Inertia::render('Characters/Show', [
            'character' => $character->load(['locations' => fn ($query) => $query->orderBy('name')]),
        ]);
    }

    public function edit(Character $character)
    {
        return Inertia::render('Characters/Edit', [
            'character' => $character,
            'allLocations' => Location::orderBy('name')->get(['id', 'name', 'type']),
            'selectedLocations' => $character->locations()->pluck('locations.id'),
            'selectedRoles' => $character->locations->pluck('pivot.role', 'id'),
        ]);
    }

    public function update(Request $request, Character $character)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'alias' => 'nullable|string|max:255',
            'status' => 'required|in:alive,deceased,missing,unknown',
            'biography' => 'nullable|string',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'integer|exists:locations,id',
            'roles' => 'nullable|array',
            'roles.*' => 'nullable|string|max:255',
        ]);

        $character->update($validated);
        $roles = $validated['roles'] ?? [];

        // Локація без переданої ролі зберігає ту роль, яку вже мала
        $links = collect($validated['location_ids'] ?? [])->mapWithKeys(fn ($id) => [
            $id => array_key_exists($id, $roles) ? ['role' => $roles[$id]] : [],
        ]);

        $character->locations()->sync($links);

        return redirect('/characters');
    }

    public function destroy(Character $character)
    {
        $character->delete();

        return redirect('/characters');
    }
}
