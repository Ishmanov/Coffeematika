<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
    $cart = Cart::where('user_id', Auth::id())->first();
        $items = [];
        $total = 0;

        if ($cart && is_array($cart->items) && count($cart->items) > 0) {
            // ОПТИМИЗАЦИЯ: Получаем все товары одним запросом, чтобы избежать проблемы N+1
            $productIds = array_column($cart->items, 'product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart->items as $item) {
                // Берем товар из загруженной коллекции
                $product = $products->get($item['product_id']);
                
                if ($product) {
                    $subtotal = $product->price * $item['quantity'];
                    $items[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'subtotal' => $subtotal
                    ];
                    $total += $subtotal;
                }
            }
        }

        return view('cart', compact('items', 'total'));    
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1'
        ]);

        $productId = (int)$request->product_id;
        $quantity = (int)$request->get('quantity', 1);
        
        // Проверяем, есть ли товар в наличии
        $product = Product::findOrFail($productId);
        if ($product->quantity <= 0) {
            return back()->with('error', 'Товар отсутствует в наличии');
        }

        $cart = Cart::firstOrCreate(
            ['user_id' => Auth::id()],
            ['items' => []]
        );

        $items = $cart->items ?? [];
        $found = false;
        $currentQuantityInCart = 0;

        // Находим текущее количество товара в корзине
        foreach ($items as $item) {
            if ($item['product_id'] == $productId) {
                $currentQuantityInCart = $item['quantity'];
                break;
            }
        }
        
        // Проверяем, не превышаем ли лимит
        if ($currentQuantityInCart + $quantity > $product->quantity) {
            return back()->with('error', 'Невозможно добавить больше товаров, чем есть в наличии. В наличии: ' . ($product->quantity - $currentQuantityInCart));
        }

        foreach ($items as &$item) {
            if ($item['product_id'] == $productId) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $items[] = ['product_id' => $productId, 'quantity' => $quantity];
        }

        $cart->items = $items;
        $cart->save();

        return back()->with('success', 'Товар добавлен в корзину');
    }

    /**
     * Обновление количества товара
     */
    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $quantity = (int)$request->quantity;
        
        // Проверяем наличие
        $product = Product::findOrFail($productId);
        if ($quantity > $product->quantity) {
            return back()->with('error', 'В наличии только ' . $product->quantity . ' шт.');
        }
        
        $cart = Cart::where('user_id', Auth::id())->first();

        if ($cart && is_array($cart->items)) {
            $items = $cart->items;
            $updated = false;

            foreach ($items as &$item) {
                // Сравниваем ID (приводим к int для надежности)
                if ((int)$item['product_id'] === (int)$productId) {
                    $item['quantity'] = $quantity;
                    $updated = true;
                    break;
                }
            }

            if ($updated) {
                // Перезаписываем items, чтобы сработал мутатор/каст
                $cart->items = $items;
                $cart->save();
            }
        }

        return back()->with('success', 'Количество обновлено');
    }

    public function remove($id)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        
        if ($cart && is_array($cart->items)) {
            // Используем нестрогое сравнение (!=) или приводим типы, так как из JSON id может прийти как строка
            $items = array_filter($cart->items, fn($item) => $item['product_id'] != $id);
            
            // array_values нужен, чтобы сбросить ключи массива (превратить JSON объект обратно в массив)
            $cart->items = array_values($items);
            $cart->save();
        }
        
        return back();
    }
}