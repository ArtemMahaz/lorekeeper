<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагувати персонажа</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f3f4f6; padding: 40px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background-color: #059669; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <a href="/characters" style="color: #2563eb; text-decoration: none;">← Назад до списку</a>

    <h2>Редагувати: {{ $character->first_name }} {{ $character->last_name }}</h2>

    <form action="/characters/{{ $character->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Ім'я</label>
            <input type="text" name="first_name" value="{{ $character->first_name }}" required>
        </div>

        <div class="form-group">
            <label>Прізвище</label>
            <input type="text" name="last_name" value="{{ $character->last_name }}">
        </div>

        <div class="form-group">
            <label>Прізвисько</label>
            <input type="text" name="alias" value="{{ $character->alias }}">
        </div>

        <div class="form-group">
            <label>Статус</label>
            <select name="status">
                <option value="alive" {{ $character->status == 'alive' ? 'selected' : '' }}>Живий(а)</option>
                <option value="deceased" {{ $character->status == 'deceased' ? 'selected' : '' }}>Мертвий(а)</option>
                <option value="missing" {{ $character->status == 'missing' ? 'selected' : '' }}>Зниклий(а)</option>
                <option value="unknown" {{ $character->status == 'unknown' ? 'selected' : '' }}>Невідомо</option>
            </select>
        </div>

        <div class="form-group">
            <label>Біографія</label>
            <textarea name="biography" rows="5">{{ $character->biography }}</textarea>
        </div>

        <button type="submit">Оновити дані</button>
    </form>
</div>

</body>
</html>
