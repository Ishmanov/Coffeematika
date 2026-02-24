<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Mail\OrderConfirmation;
use App\Mail\CancelOrderCode;
use App\Mail\CheckoutVerificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class OrderController extends Controller
{
    // Страница оформления заказа
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        
        if (!$cart || !is_array($cart->items) || count($cart->items) === 0) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $total = 0;
        $productIds = array_column($cart->items, 'product_id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($cart->items as $item) {
            $product = $products->get($item['product_id']);
            if ($product) {
                $total += $product->price * $item['quantity'];
            }
        }

        return view('checkout', compact('total'));
    }

    // Отправка кода подтверждения при оформлении заказа
    public function sendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $request->email;
        
        // Проверяем, что email принадлежит текущему пользователю
        if ($email !== Auth::user()->email) {
            return response()->json(['message' => 'Email не совпадает с вашим аккаунтом.'], 422);
        }

        $code = random_int(100000, 999999);
        // Сохраняем код в кэше на 15 минут
        Cache::put('checkout_verify:' . $email, $code, now()->addMinutes(15));

        try {
            Mail::to($email)->send(new CheckoutVerificationMail($code));
        } catch (\Exception $e) {
            return response()->json(['message' => 'Ошибка отправки письма.'], 500);
        }

        return response()->json(['message' => 'Код отправлен на ваш email.']);
    }

    // Обработка заказа
    public function store(Request $request)
    {
        $request->validate([
            'verification_code' => ['required'],
            'address' => ['required', 'string', 'min:10'],
            'card_number' => ['required', 'regex:/^[0-9]{16}$/'], 
            'card_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/[0-9]{2}$/'],
            'card_cvc' => ['required', 'regex:/^[0-9]{3}$/'],
        ], [
            'verification_code.required' => 'Введите код подтверждения, отправленный на email.',
        ]);

        // Проверяем код подтверждения
        $email = Auth::user()->email;
        $cached = Cache::get('checkout_verify:' . $email);
        if (!$cached || $cached != $request->verification_code) {
            return back()->withErrors(['verification_code' => 'Неверный или истекший код подтверждения.'])->withInput();
        }

        $cart = Cart::where('user_id', Auth::id())->first();
        if (!$cart || empty($cart->items)) {
            return back()->with('error', 'Корзина пуста');
        }

        $productIds = array_column($cart->items, 'product_id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        try {
            DB::transaction(function () use ($request, $cart, $products, $email) {
                $total = 0;
                $orderItemsData = [];

                foreach ($cart->items as $item) {
                    $product = $products->get($item['product_id']);
                    if ($product) {
                        $subtotal = $product->price * $item['quantity'];
                        $total += $subtotal;

                        $orderItemsData[] = [
                            'product_id' => $product->id,
                            'product_name' => $product->name,
                            'quantity' => $item['quantity'],
                            'price' => $product->price,
                        ];
                        
                        // Уменьшаем количество товара
                        $product->decrement('quantity', $item['quantity']);
                    }
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'status' => 'новый',
                    'total_price' => $total,
                    'address' => $request->address,
                ]);

                foreach ($orderItemsData as $data) {
                    $order->items()->create($data);
                }

                $cart->items = [];
                $cart->save();

                try {
                    Mail::to(Auth::user()->email)->send(new OrderConfirmation($order));
                } catch (\Exception $e) {}
            });

            // Удаляем код подтверждения после успешного заказа
            Cache::forget('checkout_verify:' . $email);

            return redirect()->route('orders.index')->with('success', 'Заказ успешно оформлен! Статус: Новый.');

        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка: ' . $e->getMessage());
        }
    }

    // Список заказов пользователя
    public function myOrders()
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Запрос на отмену (генерация кода)
    public function requestCancel($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($order->status !== 'новый') {
            return back()->with('error', 'Можно отменить только новый заказ.');
        }

        $code = rand(100000, 999999);
        session(['cancel_order_id' => $id, 'cancel_code' => $code]);

        try {
            Mail::to(Auth::user()->email)->send(new CancelOrderCode($code));
        } catch (\Exception $e) {
            return back()->with('error', 'Не удалось отправить код на почту.');
        }

        return view('orders.cancel_confirm', compact('id'));
    }

    // Подтверждение отмены кодом
    public function confirmCancel(Request $request)
    {
        $request->validate(['code' => 'required']);

        $savedCode = session('cancel_code');
        $orderId = session('cancel_order_id');

        if ($request->code == $savedCode) {
            $order = Order::where('id', $orderId)->where('user_id', Auth::id())->first();
            if ($order && $order->status === 'новый') {
                DB::transaction(function () use ($order) {
                    // Возвращаем товары в наличие
                    foreach ($order->items as $item) {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $product->increment('quantity', $item->quantity);
                        }
                    }
                    
                    $order->update(['status' => 'отменен']);
                });
                
                session()->forget(['cancel_code', 'cancel_order_id']);
                return redirect()->route('orders.index')->with('success', 'Заказ успешно отменен.');
            }
        }

        return back()->with('error', 'Неверный код подтверждения.');
    }
}