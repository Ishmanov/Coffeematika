<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход | Кофематика</title>
    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --accent-gold: #d4a373;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
            --error-red: #d32f2f;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .auth-card {
            background: var(--white);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .logo-link {
            text-decoration: none;
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-coffee);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin-bottom: 30px;
        }

        h2 {
            margin-bottom: 25px;
            color: var(--secondary-coffee);
            font-size: 1.5rem;
        }

        form {
            text-align: left;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--secondary-coffee);
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: var(--accent-gold);
        }

        .error {
            color: var(--error-red);
            font-size: 0.8rem;
            margin-top: 5px;
            font-weight: 500;
        }

        .general-errors {
            background: #ffebee;
            color: var(--error-red);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        button {
            width: 100%;
            background-color: var(--primary-coffee);
            color: var(--white);
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            margin-top: 10px;
        }

        button:hover {
            background-color: var(--secondary-coffee);
        }

        button:active {
            transform: scale(0.98);
        }

        .auth-footer {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #666;
        }

        .auth-footer a {
            color: var(--secondary-coffee);
            text-decoration: none;
            font-weight: bold;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <a href="/" class="logo-link">Кофематика</a>
        <h2>Вход</h2>

        @if ($errors->any())
            <div class="general-errors">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus placeholder="Введите логин">
                @error('login')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required placeholder="Введите пароль">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Войти</button>
        </form>

        <div class="auth-footer">
            <p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
        </div>
    </div>

</body>
</html>