@extends('layouts.app')

@section('title', $product->name . ' — Tolgon Drive')

@section('content')
@php
    // Предварительно считаем, сколько этого товара уже в корзине для начального состояния
    $currentQtyInCart = Auth::check() 
        ? Auth::user()->cartItems()->where('product_id', $product->id)->where('warehouse_id', session('warehouse_id') ?: 1)->value('quantity') ?? 0 
        : 0;
    $limit = $product->min_quantity ?: 1;
@endphp

<div class="row g-4" 
     x-data="cartComponent({{ $product->id }}, {{ $currentQtyInCart }}, {{ $limit }})"
     x-init="checkInitialState()">
    
    <div class="col-12">
        {{-- Навигация --}}
        <nav aria-label="breadcrumb" class="mb-3 mb-md-4">
            <ol class="breadcrumb" style="font-size: 0.9rem;">
                <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Каталог</a></li>
                @if($product->category)
                    <li class="breadcrumb-item">
                        <a href="{{ route('shop.index', ['category' => $product->category_id]) }}">
                            {{ $product->category->name }}
                        </a>
                    </li>
                @endif
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-2 p-md-4">
                <div class="row g-3 g-md-4">
                    {{-- Изображение --}}
                    <div class="col-md-6">
                        <div class="position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 0.5rem;">
                            @if($product->image_url)
                                @if(filter_var($product->image_url, FILTER_VALIDATE_URL))
                                    <img src="{{ $product->image_url }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <img src="{{ asset('storage/' . $product->image_url) }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $product->name }}" loading="lazy">
                                @endif
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <i class="bi {{ $product->category->icon ?? 'bi-box' }} fs-2 text-muted opacity-50"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Информация --}}
                    <div class="col-md-6">
                        @if($product->category)
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2" style="font-size: 0.8rem;">
                                {{ $product->category->name }}
                            </span>
                        @endif

                        <h1 class="h4 h-md-3 fw-semibold mb-2" style="font-size: 1.25rem;">{{ $product->name }}</h1>

                        <div class="d-flex flex-wrap gap-2 mb-3" style="font-size: 0.9rem;">
                            @if($product->sku)
                                <span class="text-muted">Артикул: <strong>{{ $product->sku }}</strong></span>
                            @endif
                            @if($product->is_active && $available > 0)
                                <span class="badge bg-success" style="font-size: 0.8rem;">В наличии ({{ $available }})</span>
                            @else
                                <span class="badge bg-danger" style="font-size: 0.8rem;">Нет в наличии</span>
                            @endif
                        </div>

                        <div class="mb-4">
                            <span class="fs-3 fs-md-1 fw-bold text-primary">
                                {{ number_format($product->price, 0, '.', ' ') }} с.
                            </span>
                        </div>

                        {{-- ОПИСАНИЕ ТОВАРА --}}
                        <div class="mb-4 border-top pt-3">
                            <h6 class="fw-bold small text-uppercase">Описание</h6>
                            <p class="text-muted" style="line-height: 1.6; font-size: 0.95rem;">{{ $product->description }}</p>
                        </div>

                        {{-- Кнопка покупки с лимитом --}}
                        <div class="mt-auto">
                            @auth
                            <button class="btn btn-lg w-100 shadow-sm transition-all d-flex align-items-center justify-content-center gap-2" 
                                    style="padding: 1rem 1.5rem; font-size: 1rem;"
                                    :class="limited ? 'btn-secondary' : (success ? 'btn-success' : 'btn-primary')"
                                    @click="addToCart()"
                                    :disabled="isLoading || limited || {{ $available <= 0 ? 'true' : 'false' }}">
                                
                                <template x-if="isLoading">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </template>
                                
                                <template x-if="!isLoading">
                                    <i class="bi fs-5" :class="limited ? 'bi-slash-circle' : (success ? 'bi-check-lg' : 'bi-cart-plus-fill')"></i>
                                </template>
                                <span class="d-none d-sm-inline" x-text="limited ? 'Лимит достигнут' : (success ? 'Добавлено +1!' : 'В корзину')"></span>
                                <span class="d-sm-none" x-text="limited ? 'Лимит' : (success ? 'Добавлено!' : 'Корзина')"></span>
                            </button>
                            @else
                            <a href="{{ route('login') }}" class="btn btn-lg w-100 shadow-sm btn-primary d-flex align-items-center justify-content-center gap-2" style="padding: 1rem 1.5rem; font-size: 1rem;">
                                <i class="bi bi-box-arrow-in-right fs-5"></i>
                                <span class="d-none d-sm-inline">Войти для заказа</span>
                                <span class="d-sm-none">Вход</span>
                            </a>
                            @endauth
                            {{-- Подсказка о лимите под кнопкой --}}
                            <template x-if="limited">
                                <div class="text-center mt-3 text-danger fw-bold" style="font-size: 0.95rem;">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    Макс. заказ: {{ $limit }} шт.
                                </div>
                            </template>
                        </div>

                        {{-- ДОП. ИНФО (Склад и Минималка) --}}
                        <div class="border-top mt-4 pt-3">
                            <div class="row g-2" style="font-size: 0.9rem;">
                                <div class="col-6 col-md-6 text-muted">
                                    <i class="bi bi-box-seam me-1"></i> <span class="d-none d-sm-inline">Склад:</span> {{ $available }} шт.
                                </div>
                                <div class="col-6 col-md-6 text-muted text-end text-md-start">
                                    <i class="bi bi-info-circle me-1"></i> <span class="d-none d-sm-inline">Лимит:</span> {{ $product->min_quantity ?: 1 }} шт.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ПОХОЖИЕ ТОВАРА --}}
        @if($product->category && $product->category->products->count() > 1)
            <div class="mt-5">
                <h6 class="fw-bold mb-3" style="font-size: 1.1rem;">Похожие товары</h6>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-2 g-md-3">
                    @foreach($product->category->products->where('id', '!=', $product->id)->take(4) as $related)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="position-relative overflow-hidden" style="height: 120px;">
                                    @if($related->image_url)
                                        @if(filter_var($related->image_url, FILTER_VALIDATE_URL))
                                            <img src="{{ $related->image_url }}" class="w-100 h-100" style="object-fit: cover;" loading="lazy" alt="{{ $related->name }}">
                                        @else
                                            <img src="{{ asset('storage/' . $related->image_url) }}" class="w-100 h-100" style="object-fit: cover;" loading="lazy" alt="{{ $related->name }}">
                                        @endif
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                            <i class="bi bi-box fs-4 text-muted opacity-50"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column p-2">
                                    <h6 class="card-title fw-semibold mb-2" style="font-size: 0.85rem; line-height: 1.3;">{{ substr($related->name, 0, 40) }}{{ strlen($related->name) > 40 ? '...' : '' }}</h6>
                                    <div class="mt-auto d-flex flex-column gap-2 align-items-center">
                                        <span class="fw-bold text-primary" style="font-size: 0.9rem;">{{ number_format($related->price, 0, '.', ' ') }} с.</span>
                                        <a href="{{ route('shop.show', $related) }}" class="btn btn-sm btn-outline-primary p-1 px-2 w-100" style="font-size: 0.75rem;">Смотреть</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    if (!window.cartComponentInitialized) {
        window.cartComponentInitialized = true;

        Alpine.data('cartComponent', (productId, initialQty, limit) => ({
            id: productId,
            limit: limit,
            isLoading: false,
            success: false,
            limited: initialQty >= limit,

            checkInitialState() {
                window.addEventListener('pageshow', (event) => {
                    if (event.persisted) {
                        window.location.reload();
                    }
                });
            },

            async addToCart() {
                if (this.limited) return;

                this.isLoading = true;
                try {
                    const response = await fetch(`/cart/${this.id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ quantity: 1 })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        const badge = document.getElementById('cart-badge') || document.getElementById('cart-count');
                        if (badge && data.cart_count !== undefined) {
                            badge.textContent = data.cart_count;
                            badge.style.display = 'block';
                        }
                        
                        this.success = true;
                        this.limited = data.is_limited; // Блокируем кнопку, если лимит в БД достигнут
                        
                        setTimeout(() => {
                            this.success = false;
                        }, 1000);

                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: data }));
                    } else if (response.status === 401) {
                        window.location.href = '{{ route('login') }}';
                    } else if (response.status === 422) {
                        this.limited = true;
                        if(data.message) console.warn(data.message);
                    }
                } catch (error) {
                    console.error('Ошибка:', error);
                    alert('Ошибка при добавлении в корзину');
                } finally {
                    this.isLoading = false;
                }
            }
        }));
    }
});
</script>
@endpush
@endsection