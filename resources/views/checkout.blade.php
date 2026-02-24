<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа | Кофематика</title>
    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
            --accent-gold: #d4a373;
            --error-red: #d32f2f;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-light); margin: 0; padding-bottom: 50px; }
        
        header {
            background: var(--white);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        header a { text-decoration: none; color: var(--primary-coffee); font-weight: bold; }

        .checkout-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        h1 { color: var(--primary-coffee); margin-bottom: 20px; text-align: center; }
        
        .total-summary {
            background: var(--bg-light);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            font-size: 1.2rem;
            color: var(--secondary-coffee);
        }
        .total-amount { font-weight: bold; color: var(--primary-coffee); font-size: 1.5rem; }

        .form-group { margin-bottom: 20px; }
        
        label { display: block; margin-bottom: 8px; color: var(--text-dark); font-weight: 500; }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
            font-family: inherit;
        }

        input:focus { outline: none; border-color: var(--accent-gold); }

        .card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .pay-btn {
            width: 100%;
            background: var(--primary-coffee);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
        }

        .pay-btn:hover { background: var(--secondary-coffee); }
        
        .error-msg { color: var(--error-red); font-size: 0.85rem; margin-top: 5px; }

        .secure-badge {
            text-align: center;
            margin-top: 20px;
            color: #888;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        /* Verification code input + send button */
        .code-send-wrapper {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        #verification_code {
            flex: 1;
            min-width: 0;
            height: 44px;
            padding: 0 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            box-sizing: border-box;
        }

        #verification_code:focus {
            outline: none;
            border-color: var(--accent-gold);
        }

        .send-code-btn {
            height: 44px;
            padding: 0 12px;
            border-radius: 6px;
            background: var(--accent-gold);
            color: var(--white);
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            transition: background 0.3s ease;
        }

        .send-code-btn:hover:not(:disabled) {
            background: #c69b6a;
        }

        .send-code-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<header>
    <a href="/" style="font-size: 1.5rem;">Кофематика</a>
    <a href="{{ route('cart.index') }}">← Назад в корзину</a>
</header>

<div class="checkout-container">
    <h1>Оформление заказа</h1>

    <div class="total-summary">
        К оплате: <span class="total-amount">{{ number_format($total, 0, '.', ' ') }} ₽</span>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        
        <!-- Email (readonly) -->
        <div class="form-group">
            <label for="email">Email для подтверждения</label>
            <input type="email" id="email" name="email" value="{{ Auth::user()->email }}" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
        </div>

        <!-- Код подтверждения -->
        <div class="form-group">
            <label>Код подтверждения</label>
            <div class="code-send-wrapper">
                <input type="text" id="verification_code" name="verification_code" placeholder="Код из письма" maxlength="6" value="{{ old('verification_code') }}" required>
                <button type="button" id="sendCodeBtn" class="send-code-btn">Отправить код</button>
            </div>
            @error('verification_code') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <!-- Адрес -->
        <div class="form-group">
            <label for="address">Адрес доставки</label>
            <input type="text" id="address" name="address" placeholder="г. Москва, ул. Пушкина, д. 10, кв. 5" value="{{ old('address') }}" required>
            @error('address') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        
        <h3 style="color: var(--secondary-coffee); margin-bottom: 20px;">Оплата банковской картой</h3>

        <!-- Номер карты -->
        <div class="form-group">
            <label for="card_number">Номер карты</label>
            <input type="text" id="card_number" name="card_number" placeholder="0000 0000 0000 0000" maxlength="16" required>
            @error('card_number') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="card-grid">
            <!-- Срок действия -->
            <div class="form-group">
                <label for="card_expiry">Срок действия (MM/YY)</label>
                <input type="text" id="card_expiry" name="card_expiry" placeholder="12/25" maxlength="5" required>
                @error('card_expiry') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <!-- CVC -->
            <div class="form-group">
                <label for="card_cvc">CVC / CVV</label>
                <input type="password" id="card_cvc" name="card_cvc" placeholder="123" maxlength="3" required>
                @error('card_cvc') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="pay-btn">Оплатить заказ</button>
        
        <div class="secure-badge">
            🔒 Данные защищены. Это тестовая оплата.
        </div>
    </form>
</div>

<script>
    (function(){
        const btn = document.getElementById('sendCodeBtn');
        if(!btn) return;
        
        btn.addEventListener('click', async function(){
            const email = document.querySelector('input[name="email"]').value;
            if(!email){
                alert('Email не найден.');
                return;
            }
            
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.textContent = 'Отправляю...';
            
            try{
                const res = await fetch("{{ route('checkout.send.code') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '{{ csrf_token() }}',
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