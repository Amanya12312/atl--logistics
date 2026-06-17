@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2 mb-0">Заказ #{{ $order->id }}</h1>
        <small class="text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</small>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Назад
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Информация о заказе -->
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold bg-light">
                <i class="bi bi-info-circle me-2"></i>Информация о заказе
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Статус</label>
                        <span class="badge bg-primary text-white p-2">
                            {{ $order->statusLabel }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Сумма заказа</label>
                        <span class="fs-5 fw-bold text-primary">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small d-block">Телефон</label>
                        <span class="fw-bold">{{ $order->phone ?? 'Не указан' }}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small d-block">Примечания</label>
                        <span>{{ $order->notes ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Товары в заказе -->
        <div class="card shadow-sm">
            <div class="card-header fw-semibold bg-light">
                <i class="bi bi-cart-check me-2"></i>Товары в заказе
            </div>
            <div class="card-body p-0">
                @if($order->items->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Товар</th>
                                    <th class="text-center">Количество</th>
                                    <th class="text-end">Цена</th>
                                    <th class="text-end">Сумма</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item->product->name ?? 'Товар удален' }}</div>
                                            <small class="text-muted">Артикул: {{ $item->product_id ?? '—' }}</small>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format($item->price, 0, '.', ' ') }} ₽</td>
                                        <td class="text-end fw-bold">{{ number_format($item->quantity * $item->price, 0, '.', ' ') }} ₽</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-light border-top">
                        <div class="d-flex justify-content-end">
                            <div class="text-end">
                                <small class="text-muted d-block mb-2">Итого:</small>
                                <strong class="fs-5 text-primary">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</strong>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                        Товары не добавлены
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Информация о клиенте -->
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold bg-light">
                <i class="bi bi-person me-2"></i>Клиент
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small d-block">Имя</label>
                    <span class="fw-bold">{{ $order->user->name ?? 'Гость' }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Email</label>
                    <span>{{ $order->user->email ?? '—' }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Телефон</label>
                    <span>{{ $order->phone ?? '—' }}</span>
                </div>
            </div>
        </div>

        <!-- Адрес доставки -->
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold bg-light">
                <i class="bi bi-geo-alt me-2"></i>Адрес доставки
            </div>
            <div class="card-body">
                @if($order->address)
                    <div class="mb-2">
                        <label class="text-muted small d-block">Город</label>
                        <span class="fw-bold">{{ $order->address->city->name ?? '—' }}</span>
                    </div>
                    <div class="mb-2">
                        <label class="text-muted small d-block">Адрес</label>
                        <span>{{ $order->address->address ?? '—' }}</span>
                    </div>
                    @if($order->address->zone)
                        <div class="mb-2">
                            <label class="text-muted small d-block">Зона доставки</label>
                            <span>{{ $order->address->zone->name }}</span>
                        </div>
                    @endif
                @else
                    <span class="text-muted">Адрес не указан</span>
                @endif
            </div>
        </div>

        <!-- Статус доставки -->
        @if($order->delivery)
            <div class="card shadow-sm">
                <div class="card-header fw-semibold bg-light">
                    <i class="bi bi-truck me-2"></i>Доставка
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="text-muted small d-block">Статус</label>
                        <span class="badge bg-info text-white">{{ $order->delivery->status ?? '—' }}</span>
                    </div>
                    @if($order->delivery->tracking_number)
                        <div class="mb-2">
                            <label class="text-muted small d-block">Номер отслеживания</label>
                            <span class="fw-bold">{{ $order->delivery->tracking_number }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Действия -->
<div class="mt-4 d-flex gap-2">
    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Удалить заказ навсегда?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash me-2"></i>Удалить заказ
        </button>
    </form>
</div>

@endsection