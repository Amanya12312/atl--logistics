@extends('courier.layout')

@section('title', 'Биржа заказов')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h2>
                <i class="bi bi-bag"></i> Биржа заказов
            </h2>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle"></i>
                        <span>Нет доступных заказов в вашей зоне</span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($orders as $order)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <!-- Заголовок карточки -->
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-bold">Заказ #{{ $order->id }}</div>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i> {{ $order->created_at->format('d.m.y') }}
                                    </small>
                                </div>
                                <span class="badge bg-{{ $order->delivery->status_color ?? 'secondary' }}">
                                    {{ $order->delivery->status_label ?? 'Неизвестно' }}
                                </span>
                            </div>
                        </div>

                        <!-- Тело карточки -->
                        <div class="card-body">
                            <!-- Откуда -->
                            <div class="mb-3">
                                <small class="text-muted d-block mb-2">
                                    <i class="bi bi-building"></i> Со склада
                                </small>
                                <div>
                                    <div class="fw-500" style="font-size: 0.95rem;">
                                        {{ $order->delivery->warehouse->name ?? 'Не указан' }}
                                    </div>
                                    @if($order->zone && $order->zone->city)
                                        <small class="text-muted">{{ $order->zone->city->name }}</small>
                                    @endif
                                </div>
                            </div>

                            <!-- Куда -->
                            <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                                <small class="text-muted d-block mb-2">
                                    <i class="bi bi-house-door"></i> До клиента
                                </small>
                                <div>
                                    @if($order->address)
                                        <div class="fw-500" style="font-size: 0.95rem;">
                                            {{ $order->address->address }}
                                        </div>
                                        @if($order->phone)
                                            <small class="text-muted">{{ $order->phone }}</small>
                                        @endif
                                    @else
                                        <small class="text-muted">—</small>
                                    @endif
                                </div>
                            </div>

                            <!-- Товары -->
                            <div>
                                <small class="text-muted d-block mb-2">
                                    <i class="bi bi-box"></i> Товары ({{ $order->items->count() }})
                                </small>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($order->items->take(3) as $item)
                                        <li class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-truncate" style="max-width: calc(100% - 50px);">
                                                {{ $item->product->name ?? 'Товар' }}
                                            </span>
                                            <span class="badge bg-secondary ms-2">{{ $item->quantity }}x</span>
                                        </li>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <li class="text-muted small mt-1">
                                            <i class="bi bi-plus-circle"></i> ещё {{ $order->items->count() - 3 }}
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <!-- Кнопка действия -->
                        <div class="card-footer">
                            <form action="{{ route('courier.orders.take', $order) }}" method="POST" class="d-grid">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle"></i> Взять заказ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Пагинация -->
        @if($orders->hasPages())
            <div class="row mt-5">
                <div class="col-12">
                    <nav aria-label="Навигация по страницам">
                        {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
                    </nav>
                </div>
            </div>
        @endif
    @endif
@endsection