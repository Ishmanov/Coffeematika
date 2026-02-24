<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Кофематика</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --coffee: #4e342e; --accent: #d4a373; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .navbar { background-color: var(--coffee) !important; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border-radius: 0.75rem; }
        .nav-tabs { border-bottom: 2px solid #dee2e6; }
        .nav-tabs .nav-link { color: #6c757d; border: none; padding: 1rem 1.5rem; font-weight: 600; }
        .nav-tabs .nav-link.active { color: var(--coffee); border-bottom: 3px solid var(--coffee); background: none; }
        .status-badge { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; padding: 0.4em 0.8em; border-radius: 50rem; }
        .bg-новый { background-color: #cfe2ff; color: #084298; }
        .bg-подтвержден { background-color: #d1e7dd; color: #0f5132; }
        .bg-отменен { background-color: #f8d7da; color: #842029; }
        .bg-выполнен { background-color: #e2e3e5; color: #41464b; }
        .img-thumbnail-sm { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">КОФЕМАТИКА <span class="fw-light">| Admin</span></a>
        <div class="d-flex gap-2">
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-light btn-sm">Сайт</a>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-danger btn-sm">Выйти</button></form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success')) <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div> @endif

    <ul class="nav nav-tabs mb-4" id="adminTabs">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-orders">Заказы</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-products">Товары</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-users">Пользователи</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-categories">Категории</button></li>
    </ul>

    <div class="tab-content">
        <!-- ТАБ: ЗАКАЗЫ -->
        <div class="tab-pane fade show active" id="tab-orders">
            <div class="card p-4">
                <h5 class="mb-4 fw-bold">Все заказы (сначала новые)</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light text-secondary small text-uppercase">
                            <tr>
                                <th>Заказ</th>
                                <th>Клиент</th>
                                <th>Товары</th>
                                <th>Сумма / Адрес</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><span class="fw-bold">#{{ $order->id }}</span><br><small class="text-muted">{{ $order->created_at->addHours(5)->format('d.m.Y H:i') }}</small></td>
                                <td>{{ $order->user->name ?? 'Гость' }}<br><small class="text-muted">{{ $order->user->email ?? '' }}</small></td>
                                <td class="small">
                                    @foreach($order->items as $item)
                                        <div class="text-nowrap">• {{ $item->product_name }} (x{{ $item->quantity }})</div>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ number_format($order->total_price, 0, '', ' ') }} ₽</div>
                                    <div class="text-muted x-small" style="max-width: 150px; font-size: 0.75rem;">{{ $order->address }}</div>
                                </td>
                                <td><span class="status-badge bg-{{ $order->status }}">{{ $order->status }}</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border dropdown-toggle" data-bs-toggle="dropdown">Действие</button>
                                        <ul class="dropdown-menu shadow border-0">
                                            <li><form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">@csrf<input type="hidden" name="status" value="подтвержден"><button class="dropdown-item text-success">Подтвердить</button></form></li>
                                            <li><form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">@csrf<input type="hidden" name="status" value="отменен"><button class="dropdown-item text-danger">Отклонить</button></form></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">@csrf<input type="hidden" name="status" value="выполнен"><button class="dropdown-item">Выполнен</button></form></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $orders->links() }}
            </div>
        </div>

        <!-- ТАБ: ТОВАРЫ -->
        <div class="tab-pane fade" id="tab-products">
            <div class="card p-4">
                <div class="d-flex justify-content-between mb-4">
                    <form action="{{ route('admin.index') }}" method="GET" class="d-flex gap-2 w-50">
                        <input type="text" name="search_product" class="form-control form-control-sm" placeholder="Поиск товара..." value="{{ request('search_product') }}">
                        <button class="btn btn-sm btn-secondary">Найти</button>
                    </form>
                    <button class="btn btn-sm btn-primary" onclick="openProductModal()">+ Добавить товар</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Фото</th><th>Название</th><th>Цена</th><th>Кол-во</th><th>Категории</th><th>Действия</th></tr></thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td><img src="{{ $product->image1 ? asset('storage/' . $product->image1) : 'https://via.placeholder.com/50' }}" class="img-thumbnail-sm"></td>
                                <td class="fw-bold">{{ $product->name }}</td>
                                <td>{{ number_format($product->price, 0, '.', ' ') }} ₽</td>
                                <td><span class="badge bg-info">{{ $product->quantity }}</span></td>
                                <td>@foreach($product->categories as $c) <span class="badge bg-secondary small">{{ $c->name }}</span> @endforeach</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="openProductModal({{ $product->toJson() }})">Ред.</button>
                                    <button class="btn btn-sm btn-success" onclick="openQuantityModal({{ $product->id }}, '{{ addslashes($product->name) }}')">+Кол-во</button>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Удалить</button></form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $products->links() }}
            </div>
        </div>

        <!-- ТАБ: ПОЛЬЗОВАТЕЛИ -->
        <div class="tab-pane fade" id="tab-users">
            <div class="card p-4">
                <table class="table table-sm">
                    <thead><tr><th>ID</th><th>Имя</th><th>Email</th><th>Дата</th><th>Удалить</th></tr></thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d.m.Y') }}</td>
                            <td>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Удалить?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Удалить</button></form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $users->links() }}
            </div>
        </div>

        <!-- ТАБ: КАТЕГОРИИ -->
        <div class="tab-pane fade" id="tab-categories">
            <div class="card p-4">
                <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-2 mb-4">
                    @csrf
                    <div class="col-md-5"><input type="text" name="name" class="form-control form-control-sm" placeholder="Название категории" required></div>
                    <div class="col-md-5">
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">Без родителя</option>
                            @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><button class="btn btn-sm btn-success w-100">Создать</button></div>
                </form>
                <ul class="list-group list-group-flush">
                    @foreach($categories as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $cat->name }} @if($cat->parent) <small class="text-muted">(в {{ $cat->parent->name }})</small> @endif</span>
                        <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-link text-danger p-0">Удалить</button></form>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- МОДАЛКА ТОВАРА -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="productForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div id="methodField"></div>
            <div class="modal-header"><h5 class="modal-title" id="p_modalLabel">Товар</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3">
                <div class="col-12"><label class="form-label small">Название</label><input type="text" name="name" id="p_name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small">Цена (₽)</label><input type="number" name="price" id="p_price" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small" id="p_qty_label">Количество</label><input type="number" name="quantity" id="p_quantity" class="form-control" min="0"></div>
                <div class="col-md-6"><label class="form-label small">Категории</label>
                    <select name="categories[]" id="p_categories" class="form-select" multiple required>
                        @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                    </select>
                </div>
                <div class="col-12"><label class="form-label small">Описание</label><textarea name="description" id="p_description" class="form-control" rows="3"></textarea></div>
                <div class="col-md-6"><label class="form-label small">Фото 1</label><input type="file" name="image1" class="form-control"></div>
                <div class="col-md-6"><label class="form-label small">Фото 2</label><input type="file" name="image2" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Сохранить</button></div>
        </form>
    </div>
</div>

<!-- МОДАЛКА ДОБАВЛЕНИЯ КОЛИЧЕСТВА ТОВАРА -->
<div class="modal fade" id="quantityModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="quantityForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Добавить количество товара</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="mb-3"><strong>Товар:</strong> <span id="q_productName"></span></p>
                <div class="form-group">
                    <label class="form-label">Добавить количество</label>
                    <input type="number" name="add_quantity" id="q_addQuantity" class="form-control" min="1" required placeholder="Например: 10">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="submit" class="btn btn-success">Добавить</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openQuantityModal(productId, productName) {
        document.getElementById('q_productName').textContent = productName;
        document.getElementById('q_addQuantity').value = '';
        document.getElementById('quantityForm').action = '/admin/products/' + productId + '/add-quantity';
        new bootstrap.Modal(document.getElementById('quantityModal')).show();
    }

    function openProductModal(product = null) {
        const form = document.getElementById('productForm');
        const label = document.getElementById('p_modalLabel');
        const method = document.getElementById('methodField');
        const catsSelect = document.getElementById('p_categories');
        const qtyInput = document.getElementById('p_quantity');
        const qtyLabel = document.getElementById('p_qty_label');
        
        form.reset();
        method.innerHTML = '';
        Array.from(catsSelect.options).forEach(o => o.selected = false);

        if (product) {
            label.textContent = 'Редактировать товар';
            form.action = '/admin/products/' + product.id;
            method.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            document.getElementById('p_name').value = product.name;
            document.getElementById('p_price').value = product.price;
            document.getElementById('p_description').value = product.description || '';
            qtyInput.style.display = 'none';
            qtyLabel.style.display = 'none';
            if (product.categories) {
                const ids = product.categories.map(c => c.id);
                Array.from(catsSelect.options).forEach(o => { if(ids.includes(parseInt(o.value))) o.selected = true; });
            }
        } else {
            label.textContent = 'Добавить новый товар';
            form.action = "{{ route('admin.products.store') }}";
            qtyInput.style.display = 'block';
            qtyLabel.style.display = 'block';
            qtyInput.required = true;
        }
        new bootstrap.Modal(document.getElementById('productModal')).show();
    }
</script>
</body>
</html>