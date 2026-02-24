<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Главная (редирект на О нас)
Route::get('/', function () {
    return redirect()->route('about');
})->name('home');

// Теперь страница "О нас" обрабатывается контроллером для вывода товаров
Route::get('/about', [ProductController::class, 'about'])->name('about');

// Правила регистрации
Route::get('/rules', function () {
    return view('rules');
})->name('rules');

// Авторизация и Регистрация
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/send-verification-code', [RegisterController::class, 'sendVerificationCode'])->name('send.verification.code');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Каталог (доступен всем)
Route::get('/catalog', [ProductController::class, 'index'])->name('catalog.index');

// Группа маршрутов для авторизованных пользователей
Route::middleware('auth')->group(function () {
    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

    // Профиль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Заказы
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/checkout', [OrderController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/send-code', [OrderController::class, 'sendVerificationCode'])->name('checkout.send.code');

    // Отмена заказа
    Route::post('/orders/{id}/cancel-request', [OrderController::class, 'requestCancel'])->name('orders.cancel.request');
    Route::post('/orders/cancel-confirm', [OrderController::class, 'confirmCancel'])->name('orders.cancel.confirm');
});

// --- АДМИН-ПАНЕЛЬ ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    
    // Пользователи
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Категории
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Товары
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::post('/products/{id}/add-quantity', [AdminController::class, 'addQuantity'])->name('products.addQuantity');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    // Заказы
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
});