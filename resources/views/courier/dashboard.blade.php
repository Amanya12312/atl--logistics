@extends('courier.layout')

@section('title', 'Панель курьера')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h2>
                <i class="bi bi-speedometer2"></i> Панель курьера
            </h2>
        </div>
    </div>

    <!-- Статистика -->
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body text-center py-4">
                    <div class="mb-2">
                        <i class="bi bi-check-circle" style="font-size: 1.75rem; color: var(--success);"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.75rem;">
                        {{ auth()->user()->courier->deliveries()->where('status', 'delivered')->count() }}
                    </div>
                    <small class="text-muted">Доставлено</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body text-center py-4">
                    <div class="mb-2">
                        <i class="bi bi-clock-history" style="font-size: 1.75rem; color: var(--primary);"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.75rem;">
                        {{ auth()->user()->courier->deliveries()->whereIn('status', ['assigned', 'picked_up'])->count() }}
                    </div>
                    <small class="text-muted">В работе</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body text-center py-4">
                    <div class="mb-2">
                        <i class="bi bi-bag" style="font-size: 1.75rem; color: var(--warning);"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.75rem;">
                        {{ App\Models\Order::with('delivery')->whereHas('delivery', fn($q) => $q->where('status', 'pending'))->where('zone_id', auth()->user()->courier->zone_id)->count() }}
                    </div>
                    <small class="text-muted">В бирже</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100">
                <div class="card-body text-center py-4">
                    <div class="mb-2">
                        <i class="bi bi-geo-alt-fill" style="font-size: 1.75rem; color: var(--info);"></i>
                    </div>
                    <div class="fw-bold" style="font-size: 1.1rem; line-height: 1.3;">
                        {{ auth()->user()->courier->zone->name ?? '—' }}
                    </div>
                    <small class="text-muted">Ваша зона</small>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA блоки -->
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="card h-100 border-0" style="background: linear-gradient(135deg, var(--primary) 0%, #1d4ed8 100%); color: white;">
                <div class="card-body py-5 text-center">
                    <div class="mb-3">
                        <i class="bi bi-bag-fill" style="font-size: 3rem; opacity: 0.9;"></i>
                    </div>
                    <h5 class="card-title fw-bold mb-2">Приступить к работе</h5>
                    <p class="mb-3" style="opacity: 0.9;">Выберите заказ из биржи</p>
                    <a href="{{ route('courier.orders.exchange') }}" class="btn btn-light btn-lg d-grid">
                        <i class="bi bi-shop"></i> К бирже заказов
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card h-100 border-0" style="background: linear-gradient(135deg, var(--success) 0%, #059669 100%); color: white;">
                <div class="card-body py-5 text-center">
                    <div class="mb-3">
                        <i class="bi bi-list-check" style="font-size: 3rem; opacity: 0.9;"></i>
                    </div>
                    <h5 class="card-title fw-bold mb-2">Мои активные заказы</h5>
                    <p class="mb-3" style="opacity: 0.9;">Продолжить доставку</p>
                    <a href="{{ route('courier.orders.my') }}" class="btn btn-light btn-lg d-grid">
                        <i class="bi bi-list-check"></i> Мои заказы
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection