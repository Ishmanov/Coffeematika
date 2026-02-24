<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина | Кофематика</title>
    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
            --accent-gold: #d4a373;
        }

        * {
            margin: 0;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-light);}
        
        header {
            background: var(--white);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }

        /* Nav links style update */
        header nav a {
            margin-left: 20px;
            color: var(--text-dark);
            text-decoration: none;
            transition: color 0.3s;
        }
        header nav a:hover, header nav a.active {
            color: var(--primary-coffee);
            font-weight: bold;
        }
        
        .cart-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        h1 { color: var(--primary-coffee); border-bottom: 2px solid var(--bg-light); padding-bottom: 15px; }

        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr 140px auto auto; /* Изменили колонки для контролов количества */
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--bg-light);
        }

        .cart-item img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
        .item-info h3 { margin: 0; color: var(--primary-coffee); }
        .item-price-unit { color: #888; font-size: 0.9rem; margin-top: 5px;}
        
        .item-total-price { font-weight: bold; color: var(--secondary-coffee); font-size: 1.1rem; }
        
        .remove-btn { color: #d32f2f; text-decoration: none; font-size: 0.9rem; cursor: pointer; }

        /* Стили для кнопок количества */
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid var(--secondary-coffee);
            background: transparent;
            color: var(--secondary-coffee);
            font-size: 1.2rem;
            line-height: 1;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.2s;
            padding-bottom: 3px; /* visual center fix */
        }

        .qty-btn:hover {
            background: var(--secondary-coffee);
            color: white;
        }

        .qty-input {
            width: 40px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 4px;
            font-size: 1rem;
            color: var(--text-dark);
            font-family: inherit;
        }
        
        /* Убираем стрелочки у input number */
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }

        .cart-footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-price { font-size: 1.5rem; font-weight: bold; color: var(--primary-coffee); }
        .checkout-btn {
            background: var(--primary-coffee);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .empty-cart { text-align: center; padding: 50px; }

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
        
        /* Responsive adjustments */
        @media (max-width: 600px) {
            .cart-item {
                grid-template-columns: 80px 1fr;
                grid-template-rows: auto auto auto;
                gap: 10px;
            }
            .quantity-controls { grid-column: 1 / -1; justify-content: flex-start; margin-top: 10px; }
            .item-total-price { grid-column: 2; text-align: right; }
            .remove-btn { grid-column: 2; text-align: right; }
        }
    </style>
</head>
<body>

<header>
    <a href="/" style="font-size: 1.5rem; font-weight: bold; color: var(--primary-coffee); text-decoration: none;">Кофематика</a>
    <nav>
        <a href="{{ route('about') }}">О нас</a>
        <a href="{{ route('catalog.index') }}">Каталог</a>
        <a href="{{ route('cart.index') }}" class="active">Корзина</a>
        <a href="{{ route('orders.index') }}">Заказы</a>
        <a href="{{ route('profile.edit') }}">Профиль</a>
    </nav>
</header>

<div class="cart-container">
    <h1>Ваша корзина</h1>

    @if(isset($items) && count($items) > 0)
        @foreach($items as $item)
            <div class="cart-item">
                <img src="{{ asset('storage/' . $item['product']->image1) }}" alt="">
                
                <div class="item-info">
                    <h3>{{ $item['product']->name }}</h3>
                    <p class="item-price-unit">{{ number_format($item['product']->price, 0, '.', ' ') }} ₽ / шт.</p>
                </div>

                <!-- Блок изменения количества -->
                <div class="quantity-controls">
                    <form action="{{ route('cart.update', $item['product']->id) }}" method="POST" class="qty-form">
                        @csrf
                        @method('PATCH')
                        
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                               class="qty-input" min="1" max="{{ $item['product']->quantity }}"
                               onchange="this.form.submit()"
                               title="Доступно: {{ $item['product']->quantity }} шт.">
                        
                        <small style="color: #999;">макс. {{ $item['product']->quantity }}</small>
                    </form>
                </div>

                <div class="item-total-price">{{ number_format($item['subtotal'], 0, '.', ' ') }} ₽</div>
                
                <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="remove-btn" style="background:none; border:none;">Удалить</button>
                </form>
            </div>
        @endforeach

        <div class="cart-footer">
            <div class="total-price">Итого: {{ number_format($total, 0, '.', ' ') }} ₽</div>
            <a href="{{ route('checkout.index') }}" class="checkout-btn">Оформить заказ</a>
        </div>
    @else
        <div class="empty-cart">
            <p>В корзине пока пусто :(</p>
            <a href="/catalog" style="color: var(--accent-gold); font-weight: bold; text-decoration: none;">Перейти в каталог</a>
        </div>
    @endif
</div>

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

<script>
    // Скрипт для обработки нажатия кнопок + и -
    function updateQty(btn, change) {
        const form = btn.closest('form');
        const input = form.querySelector('input[name="quantity"]');
        let newVal = parseInt(input.value) + change;
        
        // Не даем опустить ниже 1
        if (newVal < 1) newVal = 1;
        
        input.value = newVal;
        form.submit(); // Автоматически отправляем форму при клике
    }
</script>

</body>
</html>