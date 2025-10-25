<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Успешная регистрация</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 600px; 
            margin: 2rem auto; 
            padding: 2rem; 
            border: 1px solid rgba(0, 0, 0, 1); 
            border-radius: 10px; 
        }

        .success { 
            background: #d6d6d6ff; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 2rem; 
        }

        .info { 
            background: #d6d6d6ff; 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem; 
        }

    
        .btn { 
            display: inline-block; 
            background: #000000ff; 
            color: white; 
            padding: 0.75rem 1.5rem; 
            text-decoration: none; 
            border-radius: 5px; 
        }
    </style>
</head>
<body>
    <div class="success">
        <h2> Поздравляем, {{ $adventurer['name'] }}!</h2>
        <p>Вы успешно стали фанатом Ghostbusters или Скубиду</p>
    </div>

    <div class="info">
        <h3>Ваши данные:</h3>
        <p><strong>Имя:</strong> {{ $adventurer['name'] }}</p>
        <p><strong>Email:</strong> {{ $adventurer['email'] }}</p>
        <p><strong>Возраст:</strong> {{ $adventurer['age'] }}</p>
        <p><strong>Роль:</strong> 
            @if($adventurer['role'] == 'analyst') Призрачный Аналитик
            @elseif($adventurer['role'] == 'Defender') Духовный Защитник
            @elseif($adventurer['role'] == 'Hunter') Фантомный Ловец
            @endif($adventurer['role'] == 'Tactician')Призрачный Тактик
        </p>
        <p><strong>Знания:</strong> {{ implode(', ', $adventurer['interests']) }}</p>
        @if(!empty($adventurer['comment']))
            <p><strong>Комментарий:</strong> {{ $adventurer['comment'] }}</p>
        @endif
    </div>

    <a href="/" class="btn">Вернуться на главную</a>
</body>
</html>