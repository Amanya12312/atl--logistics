<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Курьер') - Доставка</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('components.theme-head')
</head>
<body>
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a href="{{ route('courier.dashboard') }}" class="navbar-brand mb-0">
                <i class="bi bi-truck"></i> Курьер
            </a>
            <div class="d-flex gap-2 flex-wrap justify-content-center flex-grow-1">
                <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-light" title="На главную">
                    <i class="bi bi-house"></i>
                    <span class="d-none d-md-inline">Главная</span>
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard.index') }}" class="btn btn-sm btn-outline-light" title="Админ панель">
                        <i class="bi bi-gear"></i>
                        <span class="d-none d-md-inline">Админ</span>
                    </a>
                @endif
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('courier.dashboard') }}" class="btn btn-sm btn-outline-light" title="Панель управления">
                    <i class="bi bi-speedometer2"></i>
                    <span class="d-none d-md-inline">Панель</span>
                </a>
                <a href="{{ route('courier.orders.exchange') }}" class="btn btn-sm btn-outline-light" title="Биржа заказов">
                    <i class="bi bi-shop"></i>
                    <span class="d-none d-md-inline">Биржа</span>
                </a>
                <a href="{{ route('courier.orders.my') }}" class="btn btn-sm btn-outline-light" title="Мои заказы">
                    <i class="bi bi-list-check"></i>
                    <span class="d-none d-md-inline">Заказы</span>
                </a>
                <div class="theme-toggle d-flex align-items-center">
                    @include('components.theme-toggle')
                </div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Выход">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-md-inline">Выход</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        <div class="container-fluid">
            @if($message = session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                </div>
            @endif

            @if($message = session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-circle"></i>
                        <span>{{ $message }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.theme-script')
</body>
</html>