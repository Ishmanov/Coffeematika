<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог | Кофематика</title>
    
    <!-- Подключение Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --accent-gold: #d4a373;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
            --gray: #e0e0e0;
            --overlay-bg: rgba(45, 36, 36, 0.8);
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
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

        .container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
            padding: 40px 5%;
        }

        /* Sidebar */
        .sidebar h3 { color: var(--primary-coffee); margin-top: 0; margin-bottom: 20px; border-bottom: 2px solid var(--accent-gold); padding-bottom: 10px; }
        .category-list { list-style: none; padding: 0; margin: 0; }
        .category-list li { margin-bottom: 10px; }
        .category-list a { text-decoration: none; color: var(--text-dark); transition: 0.3s; display: block; padding: 5px 0; }
        .category-list a:hover, .category-list a.active { color: var(--primary-coffee); font-weight: bold; transform: translateX(5px); }

        /* Catalog Grid */
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-title { margin: 0; font-size: 2rem; }
        .controls-wrapper { display: flex; gap: 15px; align-items: center; }

        .search-box { position: relative; }
        .search-box input {
            padding: 8px 35px 8px 15px;
            border-radius: 20px;
            border: 1px solid var(--gray);
            outline: none;
            width: 200px;
            transition: width 0.3s;
            color: var(--text-dark);
        }
        .search-box input:focus { border-color: var(--accent-gold); width: 250px; }
        .search-box button {
            position: absolute; right: 5px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: var(--primary-coffee); font-size: 1.1rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }

        /* --- SWIPER STYLES FOR CARD --- */
        .card-swiper {
            width: 100%;
            height: 220px;
            background: #f8f8f8;
        }

        .card-swiper img {
            width: 100%;
            height: 100%;
            object-fit:contain;
        }

        /* Настройка пагинации в карточке */
        .swiper-pagination-bullet {
            background: var(--white);
            opacity: 0.6;
            width: 8px; 
            height: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        .swiper-pagination-bullet-active {
            background: var(--primary-coffee);
            opacity: 0.8;
        }
        .swiper-button-prev, .swiper-button-next {
            color: var(--primary-coffee);
            opacity: 0.8;
            transition: opacity 0.3s;
        }
        .product-info { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .product-name { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; color: var(--primary-coffee); }
        .product-price { font-size: 1.1rem; color: var(--secondary-coffee); font-weight: bold; margin-bottom: 15px; }

        .btn-group { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .btn {
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-primary { background: var(--primary-coffee); color: white; }
        .btn-outline { border: 1px solid var(--primary-coffee); color: var(--primary-coffee); background: transparent; }
        .btn:hover { opacity: 0.8; }

        select { padding: 8px; border-radius: 5px; border: 1px solid var(--gray); cursor: pointer; }

        /* Pagination Styles */
        .pagination svg { width: 20px; height: 20px; display: inline-block; }
        .pagination nav > div:first-child { display: none; }
        .pagination nav { display: flex; align-items: center; justify-content: center; gap: 10px; }
        .pagination span[aria-current="page"] > span {
            background-color: var(--primary-coffee) !important;
            color: white !important;
            border-radius: 4px; padding: 5px 12px;
        }
        .pagination a, .pagination span {
            padding: 5px 12px; border: 1px solid var(--gray);
            border-radius: 4px; text-decoration: none; color: var(--primary-coffee);
        }

        /* --- MODAL FIXES FOR STABILITY --- */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--overlay-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(8px);
        }
        .modal-overlay.active { opacity: 1; visibility: visible; }

        .modal-window {
            background: var(--white);
            width: 95%;
            max-width: 1000px;
            border-radius: 20px;
            position: relative;
            transform: scale(0.9) translateY(40px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: row;
            max-height: 85vh;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }
        .modal-overlay.active .modal-window { transform: scale(1) translateY(0); }

        .modal-close {
            position: absolute;
            top: 20px; right: 20px;
            font-size: 30px;
            z-index: 100;
            cursor: pointer;
            background: var(--white);
            width: 45px; height: 45px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .modal-close:hover { transform: rotate(90deg); color: red; }

        .modal-gallery {
            flex: 1.2;
            background: #f4f4f4;
            position: relative;
            overflow: hidden;
            min-height: 450px;
        }
        .modal-swiper {
            width: 100%;
            height: 100%;
            opacity: 0; /* Прячем до готовности Swiper */
            transition: opacity 0.5s ease;
        }
        .modal-swiper.swiper-initialized { opacity: 1; }
        .modal-swiper img { width: 100%; height: 100%; object-fit: contain; padding: 0px; }

        .modal-content {
            flex: 1;
            padding: 50px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .modal-badge {
            background: var(--accent-gold); color: white;
            padding: 5px 15px; border-radius: 20px; font-size: 0.8rem;
            align-self: flex-start; margin-bottom: 20px;
        }
        .modal-title { font-size: 2.2rem; margin: 0 0 15px 0; color: var(--primary-coffee); }
        .modal-price { font-size: 2rem; font-weight: 800; color: var(--accent-gold); margin-bottom: 25px; }
        .modal-desc { line-height: 1.8; color: #555; margin-bottom: 40px; font-size: 1.05rem; }

        @media (max-width: 850px) {
            .container { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .modal-window { flex-direction: column; max-height: 95vh; }
            .modal-gallery { min-height: 300px; }
            .modal-body-content { grid-template-columns: 1fr; display: block; }
            .modal-gallery-container { height: 300px; min-height: 300px; padding: 0; }
            .modal-swiper { height: 300px; }
            .catalog-header { flex-direction: column; align-items: flex-start; }
            .controls-wrapper { width: 100%; justify-content: space-between; flex-wrap: wrap; }
            .search-box { width: 100%; margin-bottom: 10px; }
            .search-box input { width: 100%; }
            .search-box input:focus { width: 100%; }
        }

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

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: var(--overlay-bg, rgba(45, 36, 36, 0.8));
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            background: var(--white);
            width: 90%;
            max-width: 900px;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: row;
            max-height: 90vh;
        }
        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            color: var(--text-dark);
            cursor: pointer;
            z-index: 10;
            transition: color 0.2s;
        }
        .close-modal:hover {
            color: var(--accent-gold);
        }
        .modal-body {
            display: flex;
            flex-direction: row;
            width: 100%;
            height: 100%;
            overflow-y: auto;
        }
        .modal-left {
            width: 50%;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .modal-right {
            width: 50%;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            max-height: 400px;
        }
        .detailSwiper {
            width: 100%;
            height: 400px;
        }
        .detailSwiper .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--white);
        }
        .detailSwiper .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .modal-price {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-coffee);
            margin-bottom: 20px;
            flex-shrink: 0;
        }
        #modalTitle {
            margin-bottom: 10px;
            font-size: 26px;
            line-height: 1.2;
            color: var(--text-dark);
            flex-shrink: 0;
        }
        #modalDesc {
            flex-grow: 1; 
            overflow-y: auto; 
            margin-bottom: 20px;
            padding-right: 10px; 
            color: #555;
            line-height: 1.6;
            white-space: pre-wrap;
            font-size: 1.05rem;
        }
        #modalDesc::-webkit-scrollbar {
            width: 6px;
        }
        #modalDesc::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        #modalDesc::-webkit-scrollbar-thumb {
            background: var(--accent-gold);
            border-radius: 10px;
        }
        .add-to-cart-btn {
            flex-shrink: 0;
            background-color: var(--primary-coffee);
            color: var(--white);
            border: none;
            padding: 15px 20px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-transform: uppercase;
            font-weight: bold;
        }
        .add-to-cart-btn:hover {
            background-color: var(--accent-gold);
        }
        @media (max-width: 768px) {
            .modal-body {
                flex-direction: column;
            }
            .modal-left, .modal-right {
                width: 100%;
            }
            .modal-right {
                padding: 20px;
            }
            .detailSwiper {
                height: 300px;
            }
        }
    </style>
</head>
<body>

<header>
    <a href="/" style="font-size: 1.5rem; font-weight: bold; color: var(--primary-coffee); text-decoration: none;">Кофематика</a>
    <nav>
        <a href="{{ route('about') }}">О нас</a>
        <a href="{{ route('catalog.index') }}" class="active">Каталог</a>
        <a href="{{ route('cart.index') }}">Корзина</a>
        <a href="{{ route('orders.index') }}">Заказы</a>
        <a href="{{ route('profile.edit') }}">Профиль</a>
    </nav>
</header>

<div class="container">
    <aside class="sidebar">
        <div class="filter-group">
            <h3>Категории</h3>
            <ul class="category-list">
                <li><a href="/catalog" class="{{ !request('category') ? 'active' : '' }}">Все товары</a></li>
                @foreach($categories as $cat)
                    <li>
                        <a href="?category={{ $cat->id }}" class="{{ request('category') == $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
                        @if($cat->children->count() > 0)
                            <ul class="subcategory-list">
                                @foreach($cat->children as $child)
                                    <li><a href="?category={{ $child->id }}" class="{{ request('category') == $child->id ? 'active' : '' }}">{{ $child->name }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>

    <main>
        <div class="catalog-header">
            <h1 class="header-title">
                @if(request('search'))
                    Результаты: "{{ request('search') }}"
                @else
                    Наш кофе и оборудование
                @endif
            </h1>
            
            <div class="controls-wrapper">
                <form action="" method="GET" class="search-box">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                    <input type="text" name="search" placeholder="Поиск..." value="{{ request('search') }}">
                    <button type="submit">🔍</button>
                </form>

                <form action="" method="GET">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    <select name="sort" onchange="this.form.submit()">
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>По алфавиту (А-Я)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>По алфавиту (Я-А)</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Сначала дешевые</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Сначала дорогие</option>
                    </select>
                </form>
            </div>
        </div>
        
        @if($products->isEmpty())
             <div style="text-align: center; padding: 40px; color: var(--secondary-coffee);">
                 <h3>По вашему запросу ничего не найдено ☕</h3>
                 <p>Попробуйте изменить параметры поиска.</p>
             </div>
        @else
            <div class="product-grid">
                @foreach($products as $product)
                    {{-- Скрытый блок с данными для модального окна --}}
                    <div id="modal-data-{{ $product->id }}" style="display: none;">
                        <div class="modal-body-content">
                            <div class="modal-gallery-container">
                                <!-- Swiper Modal -->
                                <div class="swiper modal-swiper">
                                    <div class="swiper-wrapper">
                                        @if($product->image1)
                                            <div class="swiper-slide">
                                                <img src="{{ asset('storage/' . $product->image1) }}" alt="{{ $product->name }}">
                                            </div>
                                        @else
                                            <div class="swiper-slide">
                                                <img src="{{ asset('images/no-image.png') }}" alt="Нет фото">
                                            </div>
                                        @endif
                                        
                                        @if($product->image2)
                                            <div class="swiper-slide">
                                                <img src="{{ asset('storage/' . $product->image2) }}" alt="{{ $product->name }} (вид 2)">
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Add Pagination -->
                                    <div class="swiper-pagination"></div>
                                    <!-- Add Navigation -->
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>

                            <div class="modal-details-block">
                                @if($product->categories->count() > 0)
                                    <div style="margin-bottom: 15px;">
                                    @foreach($product->categories as $pCat)
                                        <span class="modal-cat-badge">{{ $pCat->name }}</span>
                                    @endforeach
                                    </div>
                                @endif
                                
                                <h2 class="modal-title">{{ $product->name }}</h2>
                                <div class="modal-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</div>
                                
                                <div class="modal-description">
                                    {{ $product->description ?? 'Описание отсутствует.' }}
                                </div>
                                
                                <p style="color: #666; font-size: 0.9rem;"><strong>В наличии:</strong> {{ $product->quantity }} шт.</p>

                                <div class="modal-actions">
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">Добавить в корзину</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Карточка товара -->
                    <div class="product-card">
                        <!-- Swiper Card -->
                        <div class="swiper card-swiper card-swiper-unique">
                            <div class="swiper-wrapper">
                                @if($product->image1)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('storage/' . $product->image1) }}" alt="{{ $product->name }}">
                                    </div>
                                @else
                                    <div class="swiper-slide">
                                        <img src="{{ asset('images/no-image.png') }}" alt="Нет фото">
                                    </div>
                                @endif

                                @if($product->image2)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('storage/' . $product->image2) }}" alt="{{ $product->name }} (вид 2)">
                                    </div>
                                @endif
                            </div>
                            <!-- Pagination for card -->
                            <div class="swiper-pagination"></div>
                        </div>

                        <div class="product-info">
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</div>
                        <div class="btn-group">
                            <button class="btn btn-outline" 
                                data-name="{{ addslashes($product->name) }}"
                                data-price="{{ number_format($product->price, 0, '.', ' ') }} ₽"
                                data-desc="{{ addslashes($product->description ?? 'Описание отсутствует.') }}"
                                data-img1="{{ $product->image1 ? asset('storage/' . $product->image1) : '' }}"
                                data-img2="{{ $product->image2 ? asset('storage/' . $product->image2) : '' }}"
                                data-quantity="{{ $product->quantity }}"
                                onclick="openDetailModal(this)">
                                Подробнее
                            </button>
                            
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-primary" style="width: 100%">В корзину</button>
                            </form>
                        </div>
                    </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination" style="margin-top: 40px;">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @endif
    </main>
</div>

<!-- Модальное окно -->
<div id="productModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-modal" onclick="closeDetailModal()">&times;</span>
            <div class="modal-body">
                <div class="modal-left">
                    <div class="swiper detailSwiper">
                        <div class="swiper-wrapper" id="modalSlides">
                            <!-- Слайды добавляются через JS -->
                        </div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="modal-right">
                    <h2 id="modalTitle">Название товара</h2>
                    <p class="modal-price" id="modalPrice">0 ₽</p>
                    <div class="modal-desc" id="modalDesc">Описание</div>
                    <p style="color: #666; font-size: 0.9rem;"><strong>В наличии:</strong> <span id="modalQuantity">0</span> шт.</p>
                    <form action="{{ route('cart.add') }}" method="POST" id="modalCartForm">
                        @csrf
                        <input type="hidden" name="product_id" id="modalProductId">
                        <button type="submit" class="add-to-cart-btn">В корзину</button>
                    </form>
                </div>
            </div>
        </div>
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

<!-- Подключение Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // 1. Инициализация Swiper для сетки каталога
    function initGridSwipers() {
        document.querySelectorAll('.card-swiper').forEach(el => {
            new Swiper(el, {
                loop: false,
                pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
                observer: true, observeParents: true
            });
        });
    }
    initGridSwipers();

    let detailSwiper = null;

    // 2. Открытие модального окна (БЕЗ МЕРЦАНИЯ)
    function openDetailModal(btn) {
        try {
            // Извлекаем данные напрямую из атрибутов кнопки
            const name = btn.getAttribute('data-name');
            const price = btn.getAttribute('data-price');
            const desc = btn.getAttribute('data-desc');
            const img1 = btn.getAttribute('data-img1');
            const img2 = btn.getAttribute('data-img2');
            const quantity = btn.getAttribute('data-quantity');
            const productId = btn.closest('.product-card').querySelector('input[name="product_id"]').value;

            // Заполняем текстовые данные
            document.getElementById('modalTitle').textContent = name;
            document.getElementById('modalPrice').textContent = price;
            document.getElementById('modalDesc').textContent = desc;
            document.getElementById('modalQuantity').textContent = quantity;

            document.getElementById('modalProductId').value = productId;

            // Очищаем и заполняем слайды
            const slidesContainer = document.getElementById('modalSlides');
            slidesContainer.innerHTML = '';

            const images = [];
            if (img1) images.push(img1);
            if (img2) images.push(img2);

            if (images.length === 0) {
                slidesContainer.innerHTML = `<div class="swiper-slide"><img src="/images/no-image.png" style="width:100%; height:100%; object-fit:contain;"></div>`;
            } else {
                images.forEach(img => {
                    slidesContainer.innerHTML += `<div class="swiper-slide"><img src="${img}" style="width:100%; height:100%; object-fit:contain;"></div>`;
                });
            }

            // Показываем модальное окно
            const modal = document.getElementById('productModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Инициализируем Swiper
            setTimeout(() => {
                if (detailSwiper) detailSwiper.destroy(true, true);
                
                detailSwiper = new Swiper('.detailSwiper', {
                    slidesPerView: 1,
                    loop: images.length > 1,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    pagination: { 
                        el: '.swiper-pagination', 
                        clickable: true 
                    },
                    observer: true,
                    observeParents: true
                });
            }, 100);
        } catch (e) {
            console.error('Ошибка модального окна:', e);
        }
    }

        function closeDetailModal() {
            const modal = document.getElementById('productModal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
            
            if (detailSwiper) {
                detailSwiper.destroy(true, true);
                detailSwiper = null;
            }
            
            setTimeout(() => {
                const slidesContainer = document.getElementById('modalSlides');
                if(slidesContainer) slidesContainer.innerHTML = '';
            }, 300);
        }

        // Закрытие по клику вне контента (на темный фон)
        document.getElementById('productModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeDetailModal();
            }
        });

        // Закрытие по клавише Esc
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeDetailModal();
        });
</script>

</body>
</html>