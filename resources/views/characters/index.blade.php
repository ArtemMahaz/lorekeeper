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

    {{-- Цикл Blade, який проходить по всіх персонажах --}}
    @foreach ($characters as $character)
        <div class="character-card">
            <h2>{{ $character->first_name }} {{ $character->last_name }}</h2>

            <span class="status {{ $character->status }}">
                {{ $character->status }}
            </span>

            <p class="biography">{{ $character->biography }}</p>
        </div>
    @endforeach

</div>

</body>
</html>
