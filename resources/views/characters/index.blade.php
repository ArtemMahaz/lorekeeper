<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Архів Персонажів</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; padding: 40px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { border-bottom: 2px solid #cbd5e1; padding-bottom: 10px; }
        .character-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .character-card h2 { margin: 0 0 10px 0; color: #1e293b; }
        .status { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .status.alive { background-color: #dcfce7; color: #166534; }
        .biography { line-height: 1.6; color: #475569; }
    </style>
</head>
<body>

<div class="container">
    <h1>Архів Персонажів</h1>
    <a href="/characters/create" style="display: inline-block; margin-bottom: 20px; background: #2563eb; color: white; padding: 10px 15px; text-decoration: none; border-radius: 6px;">+ Додати персонажа</a>

    {{-- Цикл Blade, який проходить по всіх персонажах --}}
    @foreach ($characters as $character)
        <div class="character-card">
            <h2>{{ $character->first_name }} {{ $character->last_name }}</h2>

            <span class="status {{ $character->status }}">
                {{ $character->status }}
            </span>

            <p class="biography">{{ $character->biography }}</p>

            <div style="margin-top: 15px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                <a href="/characters/{{ $character->id }}/edit" style="color: #2563eb; text-decoration: none; margin-right: 15px;">Редагувати</a>

                <form action="/characters/{{ $character->id }}" method="POST" style="display: inline;" onsubmit="return confirm('Точно видалити цього персонажа?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #dc2626; text-decoration: underline; cursor: pointer; font-size: 16px; padding: 0;">Видалити</button>
                </form>
            </div>
        </div>
    @endforeach

</div>

</body>
</html>
