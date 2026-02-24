<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация | Кофематика</title>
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
            padding: 40px 20px;
        }

        .auth-card {
            background: var(--white);
            width: 100%;
            max-width: 450px;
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
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--secondary-coffee);
        }

        input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: var(--accent-gold);
        }

        .error {
            color: var(--error-red);
            font-size: 0.75rem;
            margin-top: 4px;
            font-weight: 500;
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
            margin-top: 15px;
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

        /* Verification code input + send button */
        .code-send-wrapper {
            display: flex;
            gap: 10px;
            align-items: center; /* vertical center alignment */
        }


        /* Make input and button identical height and vertically centered */
        .code-input {
            flex: 1;           /* take remaining space */
            min-width: 0;      /* allow flex shrinking correctly */
            height: 44px;
            padding: 0 14px;   /* horizontal padding only, vertical controlled by height */
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 0.95rem;
            display: inline-flex; /* use flex to vertically center placeholder/text */
            align-items: center;
            line-height: 1;
            box-sizing: border-box;
        }

        .send-code-btn {
            width: 120px;      /* make button shorter */
            height: 44px;      /* match input height */
            padding: 0 12px;   /* horizontal padding only */
            border-radius: 8px;
            background: var(--accent-gold);
            color: var(--white);
            border: none;
            cursor: pointer;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center; /* center label */
            font-size: 0.95rem;      /* match input text size */
            box-sizing: border-box;
            margin: 0; /* ensure no default margins shift position */
        }

        .send-code-btn:disabled {
            opacity: 0.7;
            cursor: default;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <a href="/" class="logo-link">Кофематика</a>
        <h2>Регистрация</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Имя</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Как вас зовут?">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" value="{{ old('login') }}" required placeholder="Придумайте уникальный логин">
                @error('login')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="example@mail.ru">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Код подтверждения</label>
                <div class="code-send-wrapper">
                    <input type="text" name="verification_code" value="{{ old('verification_code') }}" placeholder="Код из письма" class="code-input">
                    <button type="button" id="sendCodeBtn" class="send-code-btn">Отправить код</button>
                </div>
                @error('verification_code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required placeholder="Минимум 8 символов">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Подтверждение пароля</label>
                <input type="password" name="password_confirmation" required placeholder="Повторите пароль">
            </div>

            <div class="form-group">
                <label style="font-weight:600; font-size:0.95rem; display:flex; align-items:center; gap:10px;">
                    <input type="checkbox" name="rules" id="rules" {{ old('rules') ? 'checked' : '' }} style="width:18px; height:18px;" required>
                    <span>Я принимаю <a href="{{ route('rules') }}">правила регистрации</a></span>
                </label>
                @error('rules')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit">Создать аккаунт</button>
        </form>

        <div class="auth-footer">
            <p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
        </div>
    </div>

        <script>
            (function(){
                const btn = document.getElementById('sendCodeBtn');
                if(!btn) return;
                btn.addEventListener('click', async function(){
                    const email = document.querySelector('input[name="email"]').value;
                    if(!email){
                        alert('Введите email для отправки кода.');
                        return;
                    }
                    btn.disabled = true;
                    const originalText = btn.textContent;
                    btn.textContent = 'Отправляю...';
                    try{
                        const res = await fetch("{{ route('send.verification.code') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ email })
                        });
                        if(res.ok){
                            const data = await res.json().catch(()=>({}));
                            alert(data.message || 'Код отправлен на ваш email.');
                        } else {
                            const err = await res.json().catch(()=>({message:'Ошибка отправки'}));
                            alert(err.message || 'Ошибка отправки кода.');
                        }
                    } catch(e){
                        alert('Ошибка сети. Попробуйте позже.');
                    } finally {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                });
            })();
        </script>

    </body>
    </html>