<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подтверждение отмены | Кофематика</title>
    
    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --accent-gold: #d4a373;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
            --gray: #e0e0e0;
            --danger: #e63946;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: var(--white);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-coffee);
            text-decoration: none;
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .confirm-card {
            background: var(--white);
            max-width: 450px;
            width: 100%;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center;
            border: 1px solid var(--gray);
        }

        .confirm-card h2 {
            color: var(--primary-coffee);
            margin-bottom: 15px;
        }

        .confirm-card p {
            color: var(--secondary-coffee);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .code-input {
            width: 100%;
            padding: 15px;
            font-size: 1.5rem;
            text-align: center;
            letter-spacing: 8px;
            border: 2px solid var(--gray);
            border-radius: 8px;
            margin-bottom: 25px;
            outline: none;
            transition: border-color 0.3s;
        }

        .code-input:focus {
            border-color: var(--accent-gold);
        }

        .submit-btn {
            background: var(--primary-coffee);
            color: white;
            border: none;
            padding: 15px 30px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: var(--secondary-coffee);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--secondary-coffee);
            text-decoration: none;
            font-size: 0.85rem;
        }

        .back-link:hover {
            color: var(--accent-gold);
        }

        .error-msg {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        footer {
            background: var(--primary-coffee);
            color: var(--white);
            padding: 2rem 5%;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <a href="{{ route('home') }}" class="logo">КОФЕМАТИКА</a>
</header>

<main>
    <div class="confirm-card">
        <h2>Отмена заказа #{{ $id }}</h2>
        <p>Мы отправили письмо с кодом подтверждения на ваш email. Пожалуйста, введите его ниже, чтобы завершить отмену.</p>

        @if(session('error'))
            <div class="error-msg">{{ session('error') }}</div>
        @endif

        <form action="{{ route('orders.cancel.confirm') }}" method="POST">
            @csrf
            <input type="text" name="code" class="code-input" placeholder="000000" maxlength="6" required autocomplete="off">
            <button type="submit" class="submit-btn">Подтвердить отмену</button>
        </form>

        <a href="{{ route('orders.index') }}" class="back-link">← Вернуться к списку заказов</a>
    </div>
</main>

<footer>
    <p>&copy; {{ date('Y') }} Кофематика. Все права защищены.</p>
</footer>

</body>
</html>