@extends('layouts.app')

@section('title', 'Заказ #' . $order->id)

@section('content')
<style>
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    /* Единые стили для карточек */
    .order-card {
        border: 0 !important;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
        border-radius: 1.5rem !important;
        padding: 2rem !important;
    }

    .order-card-with-top-border {
        border-top: 3px solid;
    }

    /* Тёмная тема */
    [data-theme="dark"] .order-card,
    .dark-theme .order-card {
        background-color: #181c27 !important;
        color: #e8eaf0 !important;
    }

    [data-theme="dark"] .order-card h6,
    .dark-theme .order-card h6 {
        color: #e8eaf0 !important;
    }

    [data-theme="dark"] .order-card .text-muted,
    .dark-theme .order-card .text-muted {
        color: rgba(232, 234, 240, 0.5) !important;
    }

    [data-theme="dark"] .order-card .bg-light,
    .dark-theme .order-card .bg-light {
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    [data-theme="dark"] .order-card hr,
    .dark-theme .order-card hr {
        border-top-color: rgba(255, 255, 255, 0.1) !important;
    }

    /* Horizontal Progress Bar */
    .progress-bar-horizontal {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        height: 50px;
        margin-top: 1rem;
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        position: relative;
    }

    .progress-step-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .progress-step-circle.completed {
        background-color: #198754;
        color: white;
    }

    .progress-step-circle.current {
        background-color: #0d6efd;
        color: white;
        animation: pulse 1.5s ease-in-out infinite;
        box-shadow: 0 0 0 8px rgba(13, 110, 253, 0.15);
    }

    .progress-step-circle.pending {
        background-color: #e0e0e0;
        color: #6c757d;
    }

    .progress-step-label {
        font-size: 0.75rem;
        font-weight: 500;
        text-align: center;
        color: #333;
        line-height: 1.2;
    }

    [data-theme="dark"] .progress-step-label,
    .dark-theme .progress-step-label {
        color: #e8eaf0;
    }

    .progress-step-label.pending {
        color: #6c757d;
    }

    .progress-step-connector {
        position: absolute;
        top: 8px;
        height: 2px;
        z-index: 1;
    }

    .progress-step-connector.completed {
        background-color: #198754;
    }

    .progress-step-connector.current {
        background-color: #0d6efd;
    }

    .progress-step-connector.pending {
        background-color: #e0e0e0;
    }

    /* Вертикальный таймлайн */
    .timeline-vertical {
        position: relative;
        padding: 0;
    }

    .timeline-vertical-item {
        display: flex;
        gap: 1rem;
        padding: 1rem 0;
        position: relative;
    }

    .timeline-vertical-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 23px;
        top: 48px;
        width: 2px;
        height: calc(100% + 1rem);
        background-color: #e9ecef;
    }

    .timeline-vertical-item.completed:not(:last-child)::after {
        background-color: #198754;
    }

    .timeline-vertical-item.current:not(:last-child)::after {
        background-color: #0d6efd;
    }

    .timeline-vertical-item.pending:not(:last-child)::after {
        background-color: #6c757d;
        border-top: 2px dashed #6c757d;
        background-image: repeating-linear-gradient(90deg, #6c757d 0px, #6c757d 2px, transparent 2px, transparent 6px);
        background-size: 6px 100%;
        background-position: 0 0;
        background-repeat: repeat-y;
    }

    .timeline-vertical-circle {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .timeline-vertical-circle.completed {
        background-color: rgba(25, 135, 84, 0.1);
        color: #198754;
        border: 2px solid #198754;
    }

    .timeline-vertical-circle.current {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        border: 2px solid #0d6efd;
        animation: pulse 1.5s ease-in-out infinite;
    }

    .timeline-vertical-circle.pending {
        background-color: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px dashed #6c757d;
    }

    .timeline-vertical-content {
        flex-grow: 1;
        padding-top: 0.5rem;
    }

    .timeline-vertical-title {
        font-weight: 600;
        font-size: 0.95rem;
    }

    .timeline-vertical-date {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }

    /* Тёмная тема для таймлайна */
    [data-theme="dark"] .timeline-vertical-item:not(:last-child)::after,
    .dark-theme .timeline-vertical-item:not(:last-child)::after {
        background-color: rgba(255, 255, 255, 0.1);
    }

    [data-theme="dark"] .timeline-vertical-date,
    .dark-theme .timeline-vertical-date {
        color: rgba(232, 234, 240, 0.5) !important;
    }

    /* Product table styles */
    .product-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    [data-theme="dark"] .product-item,
    .dark-theme .product-item {
        border-bottom-color: rgba(255, 255, 255, 0.1);
    }

    .product-image {
        flex-shrink: 0;
    }

    .product-image img {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
    }

    .product-info {
        flex-grow: 1;
    }

    .product-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .product-quantity-price {
        font-size: 0.9rem;
        color: #6c757d;
    }

    [data-theme="dark"] .product-quantity-price,
    .dark-theme .product-quantity-price {
        color: rgba(232, 234, 240, 0.5);
    }

    .product-total {
        font-weight: 700;
        color: #0d6efd;
        text-align: right;
    }

    .order-total {
        font-weight: 700;
        font-size: 1.5rem;
        color: #0d6efd;
    }
</style>

<div class="container">
    {{-- ЗОНА 1: ВЕРХНЯЯ (Заголовок + Дата + Прогресс-бар) --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-start justify-content-between mb-3">
                {{-- Левая часть: Заголовок + Бейдж --}}
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <div>
                        <h4 class="fw-bold mb-1">Заказ #{{ $order->id }}</h4>
                        <span class="badge bg-{{ $order->status_color }} bg-opacity-10 text-{{ $order->status_color }} border border-{{ $order->status_color }} border-opacity-25 fs-6">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>

                {{-- Правая часть: Дата заказа --}}
                <div class="text-end">
                    <small class="text-muted d-block mb-1">Дата заказа</small>
                    <span class="fw-semibold">{{ $order->created_at->locale('ru')->isoFormat('D MMMM YYYY') }}</span>
                </div>
            </div>

            {{-- Горизонтальный прогресс-бар --}}
            @php
                // Определяем состояние каждого шага
                $steps = [
                    ['label' => 'Оформлен', 'status' => 'completed'],
                    ['label' => 'Подтверждён', 'status' => ($order->status !== 'pending' && !in_array($order->delivery?->status, ['picked_up', 'in_transit', 'delivered'])) ? 'current' : ($order->status !== 'pending' ? 'completed' : 'pending')],
                    ['label' => 'У курьера', 'status' => ($order->delivery && $order->delivery->status === 'picked_up' && !in_array($order->delivery->status, ['in_transit', 'delivered'])) ? 'current' : ($order->delivery && in_array($order->delivery->status, ['picked_up', 'in_transit', 'delivered']) ? 'completed' : 'pending')],
                    ['label' => 'В пути', 'status' => ($order->delivery && $order->delivery->status === 'in_transit') ? 'current' : ($order->delivery && in_array($order->delivery->status, ['in_transit', 'delivered']) ? 'completed' : 'pending')],
                    ['label' => 'Доставлен', 'status' => ($order->delivery && $order->delivery->status === 'delivered') ? 'completed' : 'pending']
                ];

                // Определяем текущий статус
                $currentStepIndex = array_search('current', array_column($steps, 'status'));
                if ($currentStepIndex === false) {
                    $currentStepIndex = count(array_filter(array_column($steps, 'status'), function($s) { return $s === 'completed'; }));
                }
            @endphp

            <div class="progress-bar-horizontal">
                @foreach($steps as $index => $step)
                    <div class="progress-step" style="flex: 1;">
                        {{-- Соединительная линия перед текущим шагом --}}
                        @if($index > 0)
                            <div class="progress-step-connector {{ $steps[$index - 1]['status'] === 'completed' ? 'completed' : ($steps[$index - 1]['status'] === 'current' ? 'current' : 'pending') }}"
                                 style="width: calc(100% + 0.5rem); left: -50%; top: 8px;"></div>
                        @endif

                        {{-- Точка --}}
                        <div class="progress-step-circle {{ $step['status'] }}">
                            @if($step['status'] === 'completed')
                                ✓
                            @elseif($step['status'] === 'current')
                                ●
                            @else
                                ○
                            @endif
                        </div>

                        {{-- Подпись --}}
                        <div class="progress-step-label {{ $step['status'] === 'pending' ? 'pending' : '' }}">
                            {{ $step['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ЗОНА 2: ОСНОВНАЯ СОДЕРЖИМОЕ (row g-4) --}}
    <div class="row g-4 mb-4">
        {{-- Левая колонка (col-lg-7) --}}
        <div class="col-lg-7">
            {{-- Карточка "Состав заказа" --}}
            <div class="card order-card order-card-with-top-border mb-4" style="border-top-color: var(--bs-{{ $order->status_color }}) !important;">
                <h6 class="fw-bold mb-3">Состав заказа</h6>

                {{-- Товары как таблица --}}
                <div style="margin: 0 -2rem -2rem -2rem;">
                    @foreach($order->items as $item)
                        <div class="product-item">
                            {{-- Картинка товара --}}
                            <div class="product-image">
                                @if($item->product && $item->product->image_url)
                                    <img src="{{ asset('storage/' . $item->product->image_url) }}" alt="{{ $item->product->name }}" />
                                @else
                                    <div style="width: 60px; height: 60px; background-color: #f0f0f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6c757d;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </div>

                            {{-- Название товара --}}
                            <div class="product-info">
                                <div class="product-name">{{ $item->product->name ?? 'Товар удалён' }}</div>
                                <div class="product-quantity-price">{{ $item->quantity }} × {{ number_format($item->price, 0, '.', ' ') }} с.</div>
                            </div>

                            {{-- Итог по товару --}}
                            <div class="product-total">
                                {{ number_format($item->price * $item->quantity, 0, '.', ' ') }} с.
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Итого --}}
                <hr class="my-3" />
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Итого:</span>
                    <span class="order-total">{{ number_format($order->total_amount, 0, '.', ' ') }} с.</span>
                </div>
            </div>

            {{-- Карточка "Детали" --}}
            <div class="card order-card">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Детали</h6>
                <div class="small d-flex flex-column gap-3">
                    <div>
                        <small class="text-muted d-block mb-1">Адрес доставки</small>
                        <span>{{ $order->address->full_address ?? 'Не указан' }}</span>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Зона</small>
                        <span>
                            @if($order->zone)
                                {{ $order->zone->city->name }}, {{ $order->zone->name }}
                            @elseif($order->address && $order->address->city)
                                {{ $order->address->city->name }}{{ $order->address->zone ? ', ' . $order->address->zone->name : '' }}
                            @else
                                <span class="text-muted">Не указана</span>
                            @endif
                        </span>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Телефон</small>
                        <span>{{ $order->phone }}</span>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Дата заказа</small>
                        <span>{{ $order->created_at->locale('ru')->format('dd.mm.yyyy') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Правая колонка (col-lg-5) --}}
        <div class="col-lg-5">
            {{-- Карточка "Доставка" --}}
            <div class="card order-card mb-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-truck me-2 text-primary"></i>Доставка</h6>
                @if($order->delivery)
                    <div class="d-flex align-items-center gap-2">
                        <div class="flex-grow-1">
                            <small class="text-muted d-block mb-2">Статус</small>
                            <span class="badge bg-{{ $order->delivery->status_color }} bg-opacity-10 text-{{ $order->delivery->status_color }} fs-6">
                                {{ $order->delivery->status_label }}
                            </span>
                        </div>
                        <i class="bi bi-check-circle-fill text-{{ $order->delivery->status === 'delivered' ? 'success' : 'primary' }} fs-5"></i>
                    </div>

                    {{-- Вертикальный таймлайн доставки --}}
                    <div class="mt-4">
                        <small class="text-muted d-block mb-3 fw-bold">Этапы доставки</small>

                        @php
                            $timelineSteps = [
                                [
                                    'name' => 'Заказ оформлен',
                                    'icon' => 'bi-check-circle-fill',
                                    'date' => $order->created_at,
                                    'completed' => true,
                                    'status' => 'completed'
                                ],
                                [
                                    'name' => 'Подтверждён',
                                    'icon' => 'bi-hand-thumbs-up-fill',
                                    'completed' => $order->status !== 'pending',
                                    'status' => ($order->status !== 'pending' && !in_array($order->delivery->status, ['picked_up', 'in_transit', 'delivered'])) ? 'current' : ($order->status !== 'pending' ? 'completed' : 'pending')
                                ],
                                [
                                    'name' => 'Передан курьеру',
                                    'icon' => 'bi-box-seam-fill',
                                    'completed' => in_array($order->delivery->status, ['picked_up', 'in_transit', 'delivered']),
                                    'status' => ($order->delivery->status === 'picked_up' && !in_array($order->delivery->status, ['in_transit', 'delivered'])) ? 'current' : (in_array($order->delivery->status, ['picked_up', 'in_transit', 'delivered']) ? 'completed' : 'pending')
                                ],
                                [
                                    'name' => 'В пути',
                                    'icon' => 'bi-geo-alt-fill',
                                    'completed' => in_array($order->delivery->status, ['in_transit', 'delivered']),
                                    'status' => ($order->delivery->status === 'in_transit') ? 'current' : (in_array($order->delivery->status, ['in_transit', 'delivered']) ? 'completed' : 'pending')
                                ],
                                [
                                    'name' => 'Доставлен',
                                    'icon' => 'bi-check2-circle',
                                    'date' => $order->delivery->status === 'delivered' ? $order->delivery->updated_at : null,
                                    'completed' => $order->delivery->status === 'delivered',
                                    'status' => ($order->delivery->status === 'delivered') ? 'completed' : 'pending'
                                ]
                            ];
                        @endphp

                        <div class="timeline-vertical" style="padding: 0;">
                            @foreach($timelineSteps as $step)
                                <div class="timeline-vertical-item {{ $step['status'] }}" style="padding: 0.75rem 0;">
                                    <div class="timeline-vertical-circle {{ $step['status'] }}" style="width: 36px; height: 36px; font-size: 1rem;">
                                        <i class="bi {{ $step['icon'] }}"></i>
                                    </div>
                                    <div class="timeline-vertical-content" style="padding-top: 0.25rem;">
                                        <div class="timeline-vertical-title" style="font-size: 0.9rem;">{{ $step['name'] }}</div>
                                        @if($step['date'] ?? false)
                                            <div class="timeline-vertical-date" style="font-size: 0.8rem;">{{ $step['date']->locale('ru')->format('d.m H:i') }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-info d-flex align-items-center gap-2 mb-0" role="alert">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Доставка ещё не назначена</span>
                    </div>
                @endif
            </div>

            {{-- Карточка "Маршрут" --}}
            @if($order->delivery)
                <div class="card order-card">
                    <h6 class="fw-bold mb-3"><i class="bi bi-map me-2 text-primary"></i>Маршрут</h6>

                    {{-- Компактная информация --}}
                    <div class="mb-3 small">
                        <div class="mb-2">
                            <i class="bi bi-box-seam me-2 text-primary"></i><strong>{{ $order->delivery->warehouse->name ?? 'Склад' }}</strong>
                        </div>
                        <div>
                            <i class="bi bi-geo-alt-fill me-2 text-primary"></i>{{ $order->address->full_address ?? 'Адрес доставки' }}
                        </div>
                    </div>

                    {{-- Карта --}}
                    <x-delivery-map :order="$order" style="height: 280px;" />
                </div>
            @endif
        </div>
    </div>

    {{-- Кнопка отмены (только для ранних этапов) --}}
    @if(in_array($order->status, ['pending','processing']))
        <div class="row">
            <div class="col-lg-7">
                <form method="POST" action="{{ route('orders.cancel', $order) }}"
                      onsubmit="return confirm('Отменить заказ?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-x-circle me-1"></i> Отменить заказ
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>