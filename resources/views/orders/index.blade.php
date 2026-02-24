<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заказы | Кофематика</title>
    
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
            --success: #2a9d8f;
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }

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

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-coffee);
            text-decoration: none;
            letter-spacing: 1px;
        }

        nav a {
            text-decoration: none;
            color: var(--text-dark);
            margin-left: 20px;
            font-weight: 500;
            transition: color 0.3s;
        }

        nav a:hover, nav a.active {
            color: var(--accent-gold);
        }

        /* --- MAIN CONTENT --- */
        main {
            flex: 1;
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .page-title {
            color: var(--primary-coffee);
            border-bottom: 2px solid var(--accent-gold);
            display: inline-block;
            margin-bottom: 30px;
            padding-bottom: 5px;
        }

        /* Уведомления */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #f87171; }

        /* Карточка заказа */
        .order-card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            overflow: hidden;
            border: 1px solid var(--gray);
        }

        .order-header {
            background: var(--primary-coffee);
            color: var(--white);
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .order-info h3 { margin: 0; font-size: 1.1rem; }
        .order-date { font-size: 0.85rem; opacity: 0.8; }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .status-новый { background: var(--accent-gold); color: var(--primary-coffee); }
        .status-отменен { background: #b0b0b0; color: white; }
        .status-выполнен { background: var(--success); color: white; }

        .order-body { padding: 25px; }

        .order-items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .order-items-table th {
            text-align: left;
            font-size: 0.8rem;
            color: var(--secondary-coffee);
            text-transform: uppercase;
            border-bottom: 1px solid var(--gray);
            padding-bottom: 10px;
        }

        .order-items-table td {
            padding: 12px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 0.95rem;
        }

        .order-footer {
            background: #fdfaf7;
            padding: 20px 25px;
            border-top: 1px solid var(--gray);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
        }

        .delivery-address {
            font-size: 0.9rem;
            color: var(--secondary-coffee);
            max-width: 400px;
        }

        .delivery-address strong { display: block; color: var(--primary-coffee); margin-bottom: 4px; }

        .total-price {
            text-align: right;
        }
        .total-label { font-size: 0.9rem; color: var(--secondary-coffee); }
        .total-amount { 
            display: block; 
            font-size: 1.5rem; 
            font-weight: 800; 
            color: var(--primary-coffee); 
        }

        .cancel-btn {
            background: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .cancel-btn:hover {
            background: var(--danger);
            color: white;
        }

        /* Пустое состояние */
        .empty-orders {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            border: 1px dashed var(--secondary-coffee);
        }
        .catalog-link {
            display: inline-block;
            margin-top: 20px;
            background: var(--primary-coffee);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 25px;
            transition: background 0.3s;
        }
        .catalog-link:hover { background: var(--secondary-coffee); }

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

        @media (max-width: 600px) {
            header { flex-direction: column; gap: 15px; }
            nav a { margin: 0 10px; font-size: 0.9rem; }
            .order-header { flex-direction: column; align-items: flex-start; }
            .order-footer { flex-direction: column; align-items: flex-start; text-align: left; }
            .total-price { text-align: left; }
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
        <a href="{{ route('orders.index') }}" class="active">Заказы</a>
        <a href="{{ route('profile.edit') }}">Профиль</a>
    </nav>
</header>

<main>
    <h1 class="page-title">Мои заказы</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="empty-orders">
            <p style="font-size: 1.2rem; color: var(--secondary-coffee);">Вы еще не совершали заказов.</p>
            <a href="{{ route('catalog.index') }}" class="catalog-link">В каталог за покупками</a>
        </div>
    @else
        <div class="orders-list">
            @foreach($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Заказ №{{ $order->id }}</h3>
                            <span class="order-date">{{ $order->created_at->addHours(5)->translatedFormat('d F Y, H:i') }}</span>
                        </div>
                        <span class="status-badge status-{{ $order->status }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="order-body">
                        <table class="order-items-table">
                            <thead>
                                <tr>
                                    <th>Товар</th>
                                    <th style="text-align: center;">Кол-во</th>
                                    <th style="text-align: right;">Цена</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td><strong>{{ $item->product_name }}</strong></td>
                                        <td style="text-align: center;">{{ $item->quantity }}</td>
                                        <td style="text-align: right;">{{ number_format($item->price, 0, '', ' ') }} ₽</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="order-footer">
                        <div class="delivery-address">
                            <strong>Адрес доставки:</strong>
                            {{ $order->address }}
                        </div>
                        
                        <div class="total-price">
                            <span class="total-label">Итого к оплате</span>
                            <span class="total-amount">{{ number_format($order->total_price, 0, '', ' ') }} ₽</span>
                            
                            @if($order->status === 'новый')
                                <form action="{{ route('orders.cancel.request', $order->id) }}" method="POST" onsubmit="return confirm('Вы уверены, что хотите отменить заказ?')">
                                    @csrf
                                    <button type="submit" class="cancel-btn">Отменить заказ</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>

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

</body>
</html>