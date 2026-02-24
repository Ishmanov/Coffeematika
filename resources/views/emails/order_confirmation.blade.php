<!DOCTYPE html>
<html>
<head>
    <title>Чек заказа</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; border: 1px solid #eee; padding: 20px;">
        <h2 style="color: #4e342e;">Спасибо за покупку, {{ $order->user->name }}!</h2>
        <p>Ваш заказ <strong>#{{ $order->id }}</strong> успешно оплачен.</p>
        
        <p><strong>Адрес доставки:</strong> {{ $order->address }}</p>

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #faf9f6;">
                    <th style="padding: 10px; text-align: left;">Товар</th>
                    <th style="padding: 10px; text-align: center;">Кол-во</th>
                    <th style="padding: 10px; text-align: right;">Цена</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;">{{ $item->product_name }}</td>
                    <td style="padding: 10px; text-align: center;">{{ $item->quantity }}</td>
                    <td style="padding: 10px; text-align: right;">{{ number_format($item->price * $item->quantity, 0, '.', ' ') }} ₽</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: right; font-size: 1.2rem; font-weight: bold;">
            Итого: {{ number_format($order->total_price, 0, '.', ' ') }} ₽
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="text-align: center; color: #888; font-size: 0.9rem;">С уважением, команда Кофематика</p>
    </div>
</body>
</html>