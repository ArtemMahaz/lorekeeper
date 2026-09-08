<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Додати персонажа</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; padding: 40px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background-color: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #1d4ed8; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <a href="/characters" class="back-link">← Назад до списку</a>

    <h2>Додати нового персонажа</h2>

    <form action="/characters" method="POST">
        @csrf {{-- Обов'язковий токен безпеки --}}

        <div class="form-group">
            <label>Ім'я (обов'язково)</label>
            <input type="text" name="first_name" required>
        </div>

        <div class="form-group">
            <label>Прізвище</label>
            <input type="text" name="last_name">
        </div>

        <div class="form-group">
            <label>Прізвисько / Титул</label>
            <input type="text" name="alias">
        </div>

        <div class="form-group">
            <label>Статус</label>
            <select name="status">
                <option value="alive">Живий(а)</option>
                <option value="deceased">Мертвий(а)</option>
                <option value="missing">Зниклий(а)</option>
                <option value="unknown">Невідомо</option>
            </select>
        </div>

        <div class="form-group">
            <label>Біографія</label>
            <textarea name="biography" rows="5"></textarea>
        </div>

        <button type="submit">Зберегти персонажа</button>
    </form>
</div>

</body>
</html>
