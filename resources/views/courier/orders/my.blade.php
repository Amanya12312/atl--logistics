@extends('courier.layout')

@section('title', 'Мои заказы')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h2>
                <i class="bi bi-list-check"></i> Мои заказы
            </h2>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle"></i>
                        <span>У вас нет активных заказов</span>
                    </div>
                </div>
                <a href="{{ route('courier.orders.exchange') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-bag"></i> К бирже заказов
                </a>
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
                                        <i class="bi bi-calendar3"></i> {{ $order->created_at->format('d.m.y H:i') }}
                                    </small>
                                </div>
                                <span class="badge bg-{{ $order->delivery->status_color ?? 'secondary' }}">
                                    {{ $order->delivery->status_label ?? 'Неизвестно' }}
                                </span>
                            </div>
                        </div>

                        <!-- Тело карточки -->
                        <div class="card-body">
                            <!-- Информация о клиенте -->
                            <div class="mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                                <small class="text-muted d-block mb-2">
                                    <i class="bi bi-person"></i> Клиент
                                </small>
                                @if($order->address)
                                    <div class="fw-500" style="font-size: 0.95rem;">
                                        {{ $order->user->name }}
                                    </div>
                                    <div style="font-size: 0.9rem; margin: 0.5rem 0 0.5rem 0;">
                                        {{ $order->address->address }}
                                    </div>
                                    @if($order->phone)
                                        <a href="tel:{{ $order->phone }}" class="text-decoration-none" style="font-size: 0.9rem;">
                                            <i class="bi bi-telephone"></i> {{ $order->phone }}
                                        </a>
                                    @endif
                                @else
                                    <small class="text-muted">—</small>
                                @endif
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

                        <!-- Действия в зависимости от статуса -->
                        <div class="card-footer">
                            @if($order->delivery->status === 'assigned')
                                <!-- Статус: назначен, но не забран -->
                                <form action="{{ route('courier.orders.updateStatus', $order) }}" method="POST" class="d-grid">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="picked_up">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-box2"></i> Забрал со склада
                                    </button>
                                </form>
                            @elseif($order->delivery->status === 'picked_up')
                                <!-- Статус: забран, готов к доставке -->
                                <div class="d-grid gap-2">
                                    @if($order->address && $order->phone)
                                        <a href="tel:{{ $order->phone }}" class="btn btn-info btn-lg">
                                            <i class="bi bi-telephone-fill"></i> Позвонить
                                        </a>
                                        <div class="p-2 rounded" style="background-color: var(--light); font-size: 0.85rem;">
                                            <div class="text-muted small mb-1">
                                                <i class="bi bi-geo-alt"></i> Адрес доставки:
                                            </div>
                                            <div style="line-height: 1.4;">
                                                {{ $order->address->address }}
                                            </div>
                                        </div>
                                    @endif
                                    <form action="{{ route('courier.orders.updateStatus', $order) }}" method="POST" class="d-grid">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="delivered">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="bi bi-check-circle-fill"></i> Доставлено
                                        </button>
                                    </form>
                                </div>
                            @endif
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