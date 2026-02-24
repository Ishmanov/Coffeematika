<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function about()
    {
        // Получаем 5 последних товаров по дате создания с количеством > 0
        $latestProducts = Product::where('quantity', '>', 0)->orderBy('created_at', 'desc')->take(5)->get();
        return view('about', compact('latestProducts'));
    }
    
    public function index(Request $request)
    {
        // Подгружаем категории сразу
        $query = Product::with('categories')->where('quantity', '>', 0);

        // 1. Фильтрация по категории
        if ($request->filled('category')) {
            $categoryId = $request->category;
            
            // Находим категорию и её детей
            $category = Category::with('children')->find($categoryId);

            if ($category) {
                $categoryIds = $category->children->pluck('id')->push($category->id);

                $query->whereHas('categories', function($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                });
            }
        }

        // 2. Поиск (Название или Описание)
        // Добавляем условие AND ( ... OR ... ) к текущему запросу
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('description', 'LIKE', '%' . $search . '%');
            });
        }

        // 3. Сортировка
        $sort = $request->get('sort', 'name_asc');
        switch ($sort) {
            case 'price_asc': 
                $query->orderBy('price', 'asc'); 
                break;
            case 'price_desc': 
                $query->orderBy('price', 'desc'); 
                break;
            case 'name_desc': 
                $query->orderBy('name', 'desc'); 
                break;
            default: 
                $query->orderBy('name', 'asc'); 
                break;
        }

        // Пагинация (сохраняем параметры фильтров в ссылках страниц)
        $products = $query->paginate(12)->withQueryString();
        
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('catalog', compact('products', 'categories'));
    }
}