<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Order;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // --- ПОЛЬЗОВАТЕЛИ ---
        // Пагинация 50 шт., имя параметра в URL 'users_page'
        $users = User::paginate(50, ['*'], 'users_page');

        // --- ТОВАРЫ ---
        $productsQuery = Product::with('categories');

        // Поиск по товарам (название или описание)
        if ($request->filled('search_product')) {
            $search = $request->search_product;
            $productsQuery->where(function($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('description', 'LIKE', '%' . $search . '%');
            });
        }

        // Пагинация 50 шт., имя параметра в URL 'products_page'
        // appends() нужен, чтобы при переходе по страницам сохранялся поисковый запрос
        $products = $productsQuery->paginate(50, ['*'], 'products_page')
                                  ->appends($request->except('products_page'));

        $categories = Category::with('parent')->get();

        // --- ЗАКАЗЫ ---
        $orders = Order::with(['user', 'items'])
        ->orderBy('created_at', 'desc')
        ->paginate(20, ['*'], 'orders_page');

        return view('admin.index', compact('users', 'products', 'categories', 'orders'));
    }

    // Метод для смены статуса:
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:подтвержден,отменен,новый,выполнен'
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $newStatus = $request->status;
        
        DB::transaction(function () use ($order, $oldStatus, $newStatus) {
            // Если отменяем заказ, возвращаем товары в наличие
            if ($newStatus === 'отменен' && $oldStatus !== 'отменен') {
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->increment('quantity', $item->quantity);
                    }
                }
            }
            // Если восстанавливаем отмененный заказ, уменьшаем товары
            elseif ($oldStatus === 'отменен' && $newStatus !== 'отменен') {
                foreach ($order->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->decrement('quantity', $item->quantity);
                    }
                }
            }
            
            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', "Статус заказа #{$id} обновлен на '{$newStatus}'.");
    }

    // --- МЕТОДЫ ДЛЯ ПОЛЬЗОВАТЕЛЕЙ ---

    public function deleteUser($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'Нельзя удалить самого себя!');
        }
        User::destroy($id);
        return back()->with('success', 'Пользователь удален.');
    }

    // --- МЕТОДЫ ДЛЯ КАТЕГОРИЙ ---

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        Category::create($request->all());
        return back()->with('success', 'Категория добавлена.');
    }

    public function deleteCategory($id)
    {
        Category::destroy($id);
        return back()->with('success', 'Категория удалена.');
    }

    // --- МЕТОДЫ ДЛЯ ТОВАРОВ ---

    public function storeProduct(Request $request)
    {
        $this->validateProduct($request, true);

        $data = $request->except(['image1', 'image2', 'categories']); 
        
        if ($request->hasFile('image1')) {
            $data['image1'] = $request->file('image1')->store('products', 'public');
        }
        if ($request->hasFile('image2')) {
            $data['image2'] = $request->file('image2')->store('products', 'public');
        }

        $product = Product::create($data);

        if ($request->has('categories')) {
            $product->categories()->attach($request->categories);
        }

        return back()->with('success', 'Товар успешно создан.');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $this->validateProduct($request, false);

        $data = $request->except(['image1', 'image2', 'categories', 'quantity']);

        if ($request->hasFile('image1')) {
            if ($product->image1) Storage::disk('public')->delete($product->image1);
            $data['image1'] = $request->file('image1')->store('products', 'public');
        }
        if ($request->hasFile('image2')) {
            if ($product->image2) Storage::disk('public')->delete($product->image2);
            $data['image2'] = $request->file('image2')->store('products', 'public');
        }

        $product->update($data);

        if ($request->has('categories')) {
            $product->categories()->sync($request->categories);
        } else {
            $product->categories()->detach();
        }

        return back()->with('success', 'Товар обновлен.');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image1) Storage::disk('public')->delete($product->image1);
        if ($product->image2) Storage::disk('public')->delete($product->image2);

        $product->delete();
        return back()->with('success', 'Товар удален.');
    }

    public function addQuantity(Request $request, $id)
    {
        $request->validate([
            'add_quantity' => 'required|integer|min:1'
        ], [
            'add_quantity.required' => 'Введите количество товара',
            'add_quantity.integer' => 'Количество должно быть целым числом',
            'add_quantity.min' => 'Количество должно быть больше 0'
        ]);

        $product = Product::findOrFail($id);
        $product->increment('quantity', (int)$request->add_quantity);

        return back()->with('success', "Количество товара '{$product->name}' увеличено на {$request->add_quantity} шт. Всего: {$product->quantity} шт.");
    }

    private function validateProduct(Request $request, $isCreate = false)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'description' => 'nullable|string',
            'image1' => 'nullable|image|max:2048',
            'image2' => 'nullable|image|max:2048',
        ];
        
        if ($isCreate) {
            $rules['quantity'] = 'required|integer|min:0';
        }
        
        $request->validate($rules);
    }
}