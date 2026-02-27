<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас | Кофематика</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        :root {
            --primary-coffee: #4e342e;
            --secondary-coffee: #795548;
            --accent-gold: #d4a373;
            --bg-light: #faf9f6;
            --text-dark: #2d2424;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--bg-light);
        }

        /* Header & Auth Section */
        header {
            background-color: var(--white);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .logo-wrapper:hover {
            transform: scale(1.02);
        }

        .logo-svg {
            width: 50px; /* Размер иконки */
            height: 50px;
            fill: var(--primary-coffee); /* Цвет иконки */
            flex-shrink: 0;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-coffee);
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1;
        }

        .auth-block {
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Nav links style update */
        .auth-block nav a {
            margin-right: 20px;
            color: var(--text-dark);
            text-decoration: none;
            transition: color 0.3s;
        }
        .auth-block nav a:hover, .auth-block nav a.active {
            color: var(--primary-coffee);
            font-weight: bold;
        }

        .a1, .b1 {
            text-decoration: none;
            color: var(--white);
            background-color: var(--secondary-coffee);
            padding: 8px 18px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
            font-size: 0.9rem;
        }

        .a1:hover, .b1:hover {
            background-color: var(--primary-coffee);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=1920') center/cover;
            height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            text-align: center;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        /* Main Content */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 50px 20px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 80px;
        }

        @media (max-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .hero h1 { font-size: 2.5rem; }
        }

        .about-text h2 {
            color: var(--primary-coffee);
            font-size: 2rem;
            margin-bottom: 20px;
            position: relative;
        }

        .about-text h2::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: var(--accent-gold);
            margin-top: 10px;
        }

        .about-image img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 20px 20px 0 var(--accent-gold);
        }

        /* Features Section */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .feature-card {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-card i {
            font-size: 2.5rem;
            color: var(--accent-gold);
            display: block;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            margin-bottom: 10px;
            color: var(--primary-coffee);
        }

        /* Contact Section */
        .contact-section {
            background: var(--white);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        @media (max-width: 768px) {
            .contact-section { grid-template-columns: 1fr; }
        }

        .contact-info h3 {
            margin-bottom: 25px;
            color: var(--primary-coffee);
        }

        .info-item {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .map-container {
            width: 100%;
            height: 350px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        /* Styling for the embedded map iframe */
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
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

        .latest-products-section {
            margin: 4rem 0;
        }

        .latest-products-section h2 {
            text-align: center;
            color: var(--primary-coffee);
            margin-bottom: 2rem;
        }

        .swiper {
            width: 100%;
            padding: 20px 0 50px;
        }

        .product-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--primary-coffee);
        }

        .product-price {
            font-size: 1.1rem;
            color: var(--accent-gold);
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .product-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: auto;
        }

        .btn {
            padding: 0.8rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-align: center;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-detail {
            background: #f0f0f0;
            color: var(--text-dark);
        }

        .btn-add {
            background: var(--primary-coffee);
            color: var(--white);
        }

        .btn-disabled {
            background: #ccc;
            cursor: not-allowed;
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
        <a href="/" class="logo-wrapper">
            <!-- Ваш SVG логотип -->
            <svg class="logo-svg" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
                <g transform="translate(-250.000000,820.000000) scale(0.100000,-0.100000)" stroke="none">
                    <path d="M5510 6473 c-614 -33 -1051 -104 -1255 -203 -119 -57 -124 -74 -113
                    -360 16 -410 80 -779 184 -1058 49 -129 132 -304 178 -371 20 -29 36 -59 36
                    -66 0 -13 -42 -26 -145 -46 -72 -13 -319 -80 -407 -110 -78 -26 -223 -98 -280
                    -138 -24 -16 -65 -52 -92 -80 -49 -50 -49 -50 -54 -129 -4 -69 -1 -84 21 -128
                    133 -259 671 -498 1359 -604 495 -76 1137 -96 1583 -50 576 60 910 135 1245
                    280 162 70 236 111 335 185 150 113 214 235 185 355 -28 116 -211 237 -502
                    334 -63 21 -389 103 -487 122 -39 8 -7 29 74 48 230 55 535 186 720 309 88 59
                    212 173 262 242 215 293 201 669 -31 859 -150 122 -377 151 -554 70 -84 -38
                    -80 -43 -84 120 -3 163 -6 169 -90 212 -65 33 -234 87 -308 98 -19 3 -57 10
                    -85 16 -222 48 -626 86 -1007 97 l-248 6 -1 -24 c-4 -72 4 -178 16 -213 8 -22
                    12 -42 10 -44 -24 -25 -171 108 -225 203 -18 33 -38 63 -44 67 -11 7 -78 8
                    -196 1z m2048 -305 c7 -7 12 -22 12 -34 0 -86 -357 -184 -850 -233 -726 -74
                    -1660 -35 -2180 90 -105 25 -208 65 -235 90 -42 40 24 82 98 61 270 -76 564
                    -114 1087 -143 446 -25 1228 7 1555 62 33 5 87 14 120 20 79 13 271 66 304 84
                    32 18 73 19 89 3z m512 -518 c145 -74 164 -272 41 -446 -63 -89 -98 -124 -195
                    -196 -114 -83 -403 -224 -422 -205 -3 3 8 45 24 94 42 121 75 260 107 438 14
                    83 29 157 33 166 7 16 83 80 150 128 76 53 182 62 262 21z m-636 -1355 c270
                    -65 410 -111 550 -180 235 -115 255 -212 66 -314 -391 -209 -1328 -345 -2260
                    -327 -179 3 -410 13 -515 21 -763 59 -1380 203 -1552 363 -37 33 -43 45 -43
                    79 0 51 24 82 98 130 96 61 208 108 382 159 105 31 400 104 420 104 8 0 34
                    -24 58 -53 54 -68 223 -235 282 -280 191 -143 451 -251 695 -288 141 -22 566
                    -19 675 5 350 75 628 238 845 497 99 118 113 131 133 125 9 -2 84 -21 166 -41z"/>
                </g>
            </svg>
            <div class="logo-text">Кофематика</div>
        </a>
        <div class="auth-block">
            <!-- Начало блока навигации -->
            @if (!auth()->check())
                <nav>
                    <a href="{{ route('about') }}" class="active">О нас</a>
                    <a href="{{ route('catalog.index') }}">Каталог</a>
                </nav>
                <a class="a1" href="{{ route('login') }}" >Войти</a>
            @else
                <nav>
                    <a href="{{ route('about') }}" class="active">О нас</a>
                    <a href="{{ route('catalog.index') }}">Каталог</a>
                    <a href="{{ route('cart.index') }}">Корзина</a>
                    <a href="{{ route('orders.index') }}">Заказы</a>
                    <a href="{{ route('profile.edit') }}">Профиль</a>
                    @if(auth()->user()?->role === 'admin')
                        <a href="{{ url('/admin') }}">Админка</a>
                    @endif
                </nav>
            @endif
            <!-- Конец блока -->
        </div>
    </header>

    <section class="hero">
        <h1>О нас</h1>
        <p>Искусство идеального кофе в каждом зерне</p>
    </section>

    <div class="container">
        <!-- Описание магазина -->
        <div class="about-grid">
            <div class="about-text">
                <h2>Наша история</h2>
                <p>«Кофематика» — это не просто магазин, это сообщество людей, влюбленных в аромат свежеобжаренного кофе. Мы начали свой путь в 2015 году как маленькая лавка, а сегодня мы поставляем лучшее оборудование и ингредиенты для бариста и любителей домашнего кофе по всей стране.</p>
                <br>
                <p>В нашем ассортименте вы найдете всё: от экзотических сортов арабики из Эфиопии до профессиональных кофемашин, которые превратят вашу кухню в настоящую кофейню. Мы тщательно отбираем сиропы, добавки и аксессуары, чтобы каждый ваш глоток был идеальным.</p>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&q=80&w=800" alt="Интерьер Кофематики">
            </div>
        </div>

        <!-- Преимущества -->
        <div class="features">
            <div class="feature-card">
                <span>☕</span>
                <h3>Свежая обжарка</h3>
                <p>Обжариваем зерна небольшими партиями каждую неделю.</p>
            </div>
            <div class="feature-card">
                <span>🛠️</span>
                <h3>Проф. сервис</h3>
                <p>Помогаем в настройке и обслуживании кофеварок и кофемолок.</p>
            </div>
            <div class="feature-card">
                <span>🚚</span>
                <h3>Быстрая доставка</h3>
                <p>Доставляем ваш заказ в день оформления по всему городу.</p>
            </div>
        </div>

        <!-- Слайдер с последними товарами -->
        <div class="latest-products-section">
            <h2>Наши новинки</h2>
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach($latestProducts as $product)
                        <div class="swiper-slide">
                            <div class="product-card">
                                <img src="{{ $product->image1 ? asset('storage/' . $product->image1) : 'https://placehold.co/400x300?text=No+Image' }}" class="product-image" alt="{{ $product->name }}">
                                <div class="product-info">
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-price">{{ number_format($product->price, 0, '.', ' ') }} ₽</div>
                                    
                                    <div class="product-actions">
                                        <button class="btn btn-outline" 
                                            data-id="{{ $product->id }}"
                                            data-name="{{ addslashes($product->name) }}"
                                            data-price="{{ number_format($product->price, 0, '.', ' ') }} ₽"
                                            data-desc="{{ addslashes($product->description ?? 'Описание отсутствует.') }}"
                                            data-img1="{{ $product->image1 ? asset('storage/' . $product->image1) : '' }}"
                                            data-img2="{{ $product->image2 ? asset('storage/' . $product->image2) : '' }}"
                                            data-quantity="{{ $product->quantity }}"
                                            onclick="openDetailModal(this)">
                                            Подробнее
                                        </button>

                                        @auth
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <button type="submit" class="btn btn-add">В корзину</button>
                                            </form>
                                        @else
                                            <button class="btn btn-disabled" title="Войдите, чтобы добавить в корзину">В корзину</button>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>

        <!-- Контакты и Карта -->
        <div class="contact-section">
            <div class="contact-info">
                <h3>Как нас найти</h3>
                <div class="info-item">
                    <strong>Адрес:</strong> Пермь, улица Луначарского, 90
                </div>
                <div class="info-item">
                    <strong>Телефон:</strong> +7 (800) 555-35-35
                </div>
                <div class="info-item">
                    <strong>Email:</strong> hello@coffematica.ru
                </div>
                <div class="info-item">
                    <strong>Режим работы:</strong> Пн-Вс: 10:00 — 22:00
                </div>
            </div>
            <div class="map-container">
                <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A70287e745bd2b547876f300112ac1ab60d05611ccbd4d2be3c27b614dcdbd8de&amp;source=constructor" width="100%" height="350" frameborder="0"></iframe>
            </div>
        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <script>
        // Инициализация основного слайдера
        const mainSwiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: { el: ".swiper-pagination", clickable: true },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 }
            }
        });

        let detailSwiper = null;

        function openDetailModal(btn) {
        try {
            // Извлекаем данные напрямую из атрибутов кнопки
            const name = btn.getAttribute('data-name');
            const price = btn.getAttribute('data-price');
            const desc = btn.getAttribute('data-desc');
            const img1 = btn.getAttribute('data-img1');
            const img2 = btn.getAttribute('data-img2');
            const quantity = btn.getAttribute('data-quantity');

            const productId = btn.getAttribute('data-id');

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