<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Панель складского работника')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @include('components.theme-head')
    @stack('styles')
    
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <h5><i class="bi bi-boxes"></i> Склад</h5>
        </div>
        
        <ul class="sidebar-menu">
<li><a href="{{ route('storekeeper.dashboard.index') }}" class="{{ Route::is('storekeeper.dashboard.index') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Обзор (Dashboard)</a></li>
<li><a href="{{ route('storekeeper.stock.index') }}" class="{{ Route::is('storekeeper.stock.index') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Мой склад (Остатки)</a></li>
<li><a href="{{ route('storekeeper.orders.index') }}" class="{{ Route::is('storekeeper.orders.*') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Заказы на сборку</a></li>
<li><a href="{{ route('storekeeper.supplies.index') }}" class="{{ Route::is('storekeeper.supplies.*') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Приёмка поставок</a></li>
<li><a href="{{ route('storekeeper.shipping.index') }}" class="{{ Route::is('storekeeper.shipping.*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Готово к выдаче</a></li>
<li><a href="{{ route('storekeeper.inventory.index') }}" class="{{ Route::is('storekeeper.inventory.*') ? 'active' : '' }}"><i class="bi bi-card-checklist"></i> Инвентаризация</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h4 class="m-0">@yield('page-title', 'Панель складского работника')</h4>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-primary" title="На главную">
                    <i class="bi bi-house"></i>
                    <span class="d-none d-md-inline">Главная</span>
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard.index') }}" class="btn btn-sm btn-outline-primary" title="Админ панель">
                        <i class="bi bi-gear"></i>
                        <span class="d-none d-md-inline">Админ</span>
                    </a>
                @endif
                <div class="theme-toggle ms-auto d-flex align-items-center">
                    @include('components.theme-toggle')
                </div>
                <span class="me-3"><i class="bi bi-person-circle"></i> &nbsp{{Auth::user()->name }}</span>
            </div>
        </div>
        
        @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.theme-script')
</body>
</html>
