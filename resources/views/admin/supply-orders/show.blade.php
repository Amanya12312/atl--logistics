@extends('admin.layout')

@section('title', 'Заказ у поставщика #' . $supply_order->id)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-receipt me-2"></i>Заказ #{{ $supply_order->id }}</h2>
        <div class="btn-group">
            <a href="{{ route('admin.supply-orders.edit', $supply_order) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Редактировать
            </a>
            <form action="{{ route('admin.supply-orders.destroy', $supply_order) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Вы уверены?')">
                    <i class="bi bi-trash me-2"></i>Удалить
                </button>
            </form>
            <a href="{{ route('admin.supply-orders.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Назад
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Информация о заказе</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Поставщик:</strong><br>
                            <span class="text-primary">{{ $supply_order->supplier->name }}</span><br>
                            <small class="text-muted">
                                {{ $supply_order->supplier->contact_person }}<br>
                                {{ $supply_order->supplier->phone }}
                            </small>
                        </div>
                        <div class="col-md-4">
                            <strong>Склад:</strong><br>
                            <span class="text-success">{{ $supply_order->warehouse->name }}</span><br>
                            <small class="text-muted">{{ $supply_order->warehouse->city->name }}</small>
                        </div>
                        <div class="col-md-4">
                            <strong>Статус заказа:</strong><br>
                            @php
                                $statusMap = [
                                    'draft' => ['Черновик', 'secondary'],
                                    'sent' => ['Отправлен', 'primary'],
                                    'confirmed' => ['Подтверждён', 'info'],
                                    'received' => ['Получен', 'success'],
                                    'cancelled' => ['Отменён', 'danger']
                                ];
                                [$statusText, $statusClass] = $statusMap[$supply_order->status] ?? ['Неизвестно', 'secondary'];
                            @endphp
                            <span class="badge bg-{{ $statusClass }}">{{ $statusText }}</span>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Дата заказа:</strong><br>
                            {{ $supply_order->order_date->format('d.m.Y') }}
                        </div>
                        <div class="col-md-6">
                            <strong>Ожидаемая доставка:</strong><br>
                            {{ $supply_order->expected_at->format('d.m.Y') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Товары в заказе ({{ $supply_order->items->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr class="table-light">
                                    <th>Товар</th>
                                    <th class="text-center">Кол-во</th>
                                    <th class="text-right">Цена за ед.</th>
                                    <th class="text-right">Сумма</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($supply_order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->product->name }}</strong><br>
                                        <small class="text-muted">SKU: {{ $item->product->sku ?? 'N/A' }}</small>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right">{{ number_format($item->price, 2, '.', ' ') }} ₽</td>
                                    <td class="text-right">
                                        <strong>{{ number_format($item->quantity * $item->price, 2, '.', ' ') }} ₽</strong>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox"></i> Нет товаров в заказе
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top: 1rem;">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Итоговая стоимость</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Товаров на сумму:</span>
                        <strong>{{ number_format($supply_order->total_amount, 2, '.', ' ') }} ₽</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="h6">Итого:</span>
                        <strong class="h6">{{ number_format($supply_order->total_amount, 2, '.', ' ') }} ₽</strong>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">История</h5>
                </div>
                <div class="card-body">
                    <div class="small text-muted">
                        <div class="mb-2">
                            <strong>Создан:</strong><br>
                            {{ $supply_order->created_at->format('d.m.Y H:i') }}
                        </div>
                        @if($supply_order->created_at != $supply_order->updated_at)
                        <div>
                            <strong>Обновлен:</strong><br>
                            {{ $supply_order->updated_at->format('d.m.Y H:i') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
