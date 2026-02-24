<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль | Кофематика</title>
    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
            --accent-gold: #d4a373;
            --success: #2e7d32;
            --danger: #c62828;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-light); margin: 0; color: var(--text-dark); }
        
        header {
            background: var(--white);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        nav a {
            margin-left: 20px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        nav a:hover, nav a.active {
            color: var(--primary-coffee);
            font-weight: bold;
        }

        .profile-container {
            max-width: 600px;
            margin: 0 auto 50px auto;
            background: var(--white);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        h1 { 
            color: var(--primary-coffee); 
            border-bottom: 2px solid var(--bg-light); 
            padding-bottom: 15px; 
            margin-top: 0;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--secondary-coffee);
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 5px rgba(212, 163, 115, 0.3);
        }

        .btn-save {
            background: var(--primary-coffee);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            font-size: 1.1rem;
            transition: background 0.3s;
            margin-bottom: 15px;
        }

        .btn-save:hover {
            background: var(--secondary-coffee);
        }

        .btn-logout {
            background: transparent;
            color: var(--danger);
            padding: 12px;
            border: 2px solid var(--danger);
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            font-size: 1rem;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
            display: block;
            box-sizing: border-box;
        }

        .btn-logout:hover {
            background: var(--danger);
            color: white;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: var(--success);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c8e6c9;
        }

        .alert-errors {
            background-color: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            list-style-position: inside;
        }

        .password-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 1.1rem;
            color: var(--primary-coffee);
            margin-bottom: 15px;
            display: block;
        }

        footer{
            display: flex;
            justify-content: space-around;
            padding: 30px 0px;
            background: var(--primary-coffee);
            color: var(--white);
            margin-top: 50px;
            font-size: small;
        }

        footer p {
            margin: 5px 0px;
        }

        footer div {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>
</head>
<body>

<header>
    <a href="/" style="font-size: 1.5rem; font-weight: bold; color: var(--primary-coffee); text-decoration: none;">Кофематика</a>
    <nav>
        <a href="{{ route('about') }}">О нас</a>
        <a href="{{ route('catalog.index') }}">Каталог</a>
        <a href="{{ route('cart.index') }}">Корзина</a>
        <a href="{{ route('orders.index') }}">Заказы</a>
        <a href="{{ route('profile.edit') }}" class="active">Профиль</a>
    </nav>
</header>

<div class="profile-container">
    <h1>Личный кабинет</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-errors">
            <ul style="margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Ваше имя</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" value="{{ old('login', $user->login) }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="password-section">
            <span class="section-title">Смена пароля (оставьте пустым, если не хотите менять)</span>
            
            <div class="form-group">
                <label>Новый пароль</label>
                <input type="password" name="password">
            </div>

            <div class="form-group">
                <label>Подтвердите новый пароль</label>
                <input type="password" name="password_confirmation">
            </div>
        </div>

        <button type="submit" class="btn-save">Сохранить изменения</button>
    </form>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout">Выйти из аккаунта</button>
    </form>
</div>

</body>

<footer>
        <div>
            <p>Адрес: Пермь, улица Луначарского, 90 </p>
            <p>Режим работы: Пн-Вс: 10:00 — 22:00 </p>
        </div>
        <div>
            <p>Email: hello@coffematica.ru </p>
            <p>Телефон: +7 (800) 555-35-35 </p>
        </div>
        <div>
            <p>&copy; 2024 Кофематика. Все права защищены.</p>
        </div>
    </footer>

</html>