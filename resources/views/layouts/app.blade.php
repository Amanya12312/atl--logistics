<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    @include('components.theme-head')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'To Drive')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<header>

    {{-- Верхняя панель --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-2">
        <div class="container">

            {{-- Логотип --}}
            <a class="navbar-brand fw-bold fs-4 me-4" href="{{ url('/') }}">
                AT<span>Logistic</span>
            </a>
            {{-- Поиск (desktop) --}}
            <form class="nav-search d-none d-lg-flex flex-grow-1 me-4"
                  action="{{ route('shop.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                           placeholder="Поиск товаров..."
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            {{-- Правая часть --}}
            <div class="d-flex align-items-center gap-2">
                {{-- Тёмная тема --}}
            <div class="theme-toggle me-1 d-flex align-items-center">
                @include('components.theme-toggle')
            </div>

                {{-- Корзина --}}
                <a href="{{ route('cart.index') }}" class="btn btn-outline-primary position-relative">
                    <i class="bi bi-cart3"></i>
                   @auth
    <span class="position-absolute cart-badge badge rounded-pill bg-danger"
          id="cart-badge"
          style="top: -8px; right: -8px; font-size: 0.7rem; {{ Auth::user()->cartItems()->count() === 0 ? 'display:none' : '' }}">
        {{ Auth::user()->cartItems()->count() }}
    </span>
@endauth
                </a>

                {{-- Профиль --}}
              @auth
    <div class="dropdown" x-data="{ open: false }" @click.away="open = false">
        {{-- Кнопка --}}
        <button 
            class="btn btn-outline-secondary dropdown-toggle" 
            type="button"
            :class="{ 'show': open }"
            @click="open = !open"
            :aria-expanded="open"
        >
            <i class="bi bi-person-circle me-1"></i>
            {{ Auth::user()->name }}
        </button>

        {{-- Меню --}}
        <ul 
            class="dropdown-menu dropdown-menu-end" 
            :class="{ 'show': open }"
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            style="display: none; position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 40px);"
        >
            <li>
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person me-2"></i>Профиль
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('orders.index') }}">
                    <i class="bi bi-box-seam me-2"></i>Мои заказы
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            @if(auth()->user()->role === 'admin')
                <li>
                    <a class="dropdown-item" href="{{ route('admin.dashboard.index') }}">
                        <i class="bi bi-gear me-2"></i>Админ панель
                    </a>
                </li>
            @endif
            @if(auth()->user()->role === 'admin' && auth()->user()->storekeeper)
                <li>
                    <a class="dropdown-item" href="{{ route('storekeeper.dashboard.index') }}">
                        <i class="bi bi-boxes me-2"></i>Панель склада
                    </a>
                </li>
            @endif
            @if(auth()->user()->role === 'admin' && auth()->user()->courier)
                <li>
                    <a class="dropdown-item" href="{{ route('courier.dashboard') }}">
                        <i class="bi bi-truck me-2"></i>Панель курьера
                    </a>
                </li>
            @endif
            @if(auth()->user()->role === 'storekeeper' && auth()->user()->storekeeper)
                <li>
                    <a class="dropdown-item" href="{{ route('storekeeper.dashboard.index') }}">
                        <i class="bi bi-boxes me-2"></i>Мой склад
                    </a>
                </li>
            @endif
            @if(auth()->user()->role === 'courier' && auth()->user()->courier)
                <li>
                    <a class="dropdown-item" href="{{ route('courier.dashboard') }}">
                        <i class="bi bi-truck me-2"></i>Мои доставки
                    </a>
                </li>
            @endif
            @if(auth()->user()->role === 'logist')
                <li>
                    <a class="dropdown-item" href="{{ route('logist.dashboard') }}">
                        <i class="bi bi-graph-up me-2"></i>Панель логиста
                    </a>
                </li>
            @endif
            @if(auth()->user()->role === 'admin' || (auth()->user()->storekeeper && auth()->user()->role === 'storekeeper') || (auth()->user()->courier && auth()->user()->role === 'courier') || auth()->user()->role === 'logist')
                <li><hr class="dropdown-divider"></li>
            @endif
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item text-danger" type="submit">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </button>
                </form>
            </li>
        </ul>
    </div>
@else
    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Войти</a>
    <a href="{{ route('register') }}" class="btn btn-primary">Регистрация</a>
@endauth
            </div>

            {{-- Поиск (mobile toggle) --}}
            <button class="navbar-toggler border-0 ms-2 d-lg-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mobileSearch">
                <i class="bi bi-search"></i>
            </button>
        </div>

        {{-- Поиск mobile --}}
        <div class="collapse container pt-2 d-lg-none" id="mobileSearch">
            <form action="{{ route('shop.index') }}" method="GET">
                <div class="input-group mb-2">
                    <input type="text" name="search" class="form-control"
                           placeholder="Поиск товаров..."
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </nav>

    {{-- Панель категорий --}}
    <div class="category-bar d-none d-lg-block">
        <div class="container">
            <ul class="nav flex-nowrap overflow-auto">
                <li class="nav-item">
                    <a href="{{ route('shop.index') }}"
                       class="nav-link {{ !request('category') ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-grid-3x3-gap"></i> Все товары
                    </a>
                </li>
                @php
                    $categoryIcons = [
                        'Электроника' => 'bi-phone',
                        'Одежда и обувь' => 'bi-bag',
                        'Дом и сад' => 'bi-house',
                        'Бытовая техника' => 'bi-lightning-charge',
                        'Красота и здоровье' => 'bi-heart-pulse',
                    ];
                @endphp
                
                @forelse($featuredCategories as $category)
                    <li class="nav-item">
                        <a href="{{ route('shop.index', ['category' => $category->id]) }}"
                           class="nav-link {{ request('category') == $category->id ? 'active fw-semibold' : '' }}">
                            <i class="bi {{ $categoryIcons[$category->name] ?? 'bi-tag' }}"></i> {{ $category->name }}
                        </a>
                    </li>
                @empty
                    {{-- Fallback if no categories found --}}
                    <li class="nav-item">
                        <a href="{{ route('shop.index') }}" class="nav-link">
                            <i class="bi bi-exclamation-circle"></i> Категории не загружены
                        </a>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

</header>


<main class="py-4 flex-grow-1">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

{{-- ВАЖНО: Компонент footer уже содержит тег <footer>, не оборачиваем его еще раз! --}}
<x-footers.main-footer />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@auth
<script>
    // Твой код для корзины...
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) window.location.reload(); 
    });

    window.addEventListener('cart-updated', function(e) {
        if (e.detail && e.detail.cart_count !== undefined) {
            renderBadge(e.detail.cart_count);
        } else {
            updateCartBadge();
        }
    });

    function updateCartBadge() {
        fetch('{{ route("cart.count") }}', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => renderBadge(data.count));
    }

    function renderBadge(count) {
        const badge = document.getElementById('cart-badge');
        if (!badge) return;
        badge.textContent = count;
        badge.style.setProperty('display', count > 0 ? 'block' : 'none', 'important');
    }
</script>
@endauth
@include('components.theme-script')

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

@stack('scripts')


</body>
</html>