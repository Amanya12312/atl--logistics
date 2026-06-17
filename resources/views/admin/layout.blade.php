<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
    @include('components.theme-head')
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
      <x-sidebars.admin-sidebar />
        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex gap-2 mb-3 mt-3 align-items-center">
                <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-primary" title="На главную">
                    <i class="bi bi-house"></i>
                    На главную
                </a>
                @if(auth()->user()->role === 'admin' && auth()->user()->storekeeper)
                    <a href="{{ route('storekeeper.dashboard.index') }}" class="btn btn-sm btn-outline-primary" title="Панель склада">
                        <i class="bi bi-boxes"></i>
                        Склад
                    </a>
                @endif
                @if(auth()->user()->role === 'admin' && auth()->user()->courier)
                    <a href="{{ route('courier.dashboard') }}" class="btn btn-sm btn-outline-primary" title="Панель курьера">
                        <i class="bi bi-truck"></i>
                        Курьер
                    </a>
                @endif
                <div class="theme-toggle ms-auto d-flex align-items-center">
                    @include('components.theme-toggle')
                </div>
            </div>
            @yield('content')
        </main>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('components.theme-script')
    @stack('scripts')
</body>
</html>
