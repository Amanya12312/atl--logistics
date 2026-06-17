@extends('layouts.app')

@section('title', 'Мои заказы')

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-box-seam me-2"></i>Мои заказы</h4>

@if($orders->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-bag-x fs-2 text-muted opacity-50 d-block mb-3"></i>
        <h5 class="text-muted">У вас пока нет заказов</h5>
        <a href="{{ route('shop.index') }}" class="btn btn-primary mt-3">Перейти в каталог</a>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($orders as $order)
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <span class="fw-bold">Заказ #{{ $order->id }}</span>
                            <span class="text-muted small ms-2">
                                {{ $order->created_at->locale('ru')->isoFormat('D MMM YYYY, HH:mm') }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            {{-- Аксессоры из модели: status_color и status_label --}}
                            <span class="badge bg-{{ $order->status_color }} bg-opacity-10 text-{{ $order->status_color }} border border-{{ $order->status_color }} border-opacity-25">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </div>

                    {{-- Позиции товаров с картинками --}}
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        @foreach($order->items->take(3) as $item)
                            <div class="d-flex align-items-center gap-2 bg-light rounded p-2">
                                {{-- Картинка товара --}}
                                <div style="flex-shrink: 0;">
                                    @if($item->product && $item->product->image_url)
                                        <img src="{{ asset('storage/' . $item->product->image_url) }}" 
                                             alt="{{ $item->product->name }}"
                                             style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                    @else
                                        <div style="width: 40px; height: 40px; border-radius: 4px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                            <i class="bi bi-image" style="font-size: 0.9rem;"></i>
                                        </div>
                                    @endif
                                </div>
                                {{-- Название и количество --}}
                                <div style="flex-grow: 1;">
                                    <span class="small fw-semibold d-block">{{ $item->product->name ?? 'Товар удалён' }}</span>
                                    <span class="small text-muted">× {{ $item->quantity }}</span>
                                </div>
                            </div>
                        @endforeach
                        @if($order->items->count() > 3)
                            <div class="d-flex align-items-center bg-light rounded px-3 py-2">
                                <span class="small text-muted">
                                    +{{ $order->items->count() - 3 }} ещё
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <span class="text-muted small">Итого:</span>
                            <span class="fw-bold text-primary ms-1">
                                {{ number_format($order->total_amount, 0, '.', ' ') }} с.
                            </span>
                            {{-- Проверяем наличие адреса доставки --}}
                            @if($order->delivery && $order->delivery->address)
                                <span class="text-muted small ms-3">
                                    <i class="bi bi-truck me-1"></i>{{ $order->delivery->address }}
                                </span>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            {{-- Отменить можно только до того, как заказ ушел в доставку --}}
                            @if(in_array($order->status, ['pending','processing']))
                                <form method="POST" action="{{ route('orders.cancel', $order) }}"
                                      onsubmit="return confirm('Отменить заказ #{{ $order->id }}?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Отменить</button>
                                </form>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                Подробнее
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection