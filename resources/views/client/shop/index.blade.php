@extends('layouts.app')

@section('title', 'Каталог товаров — Tolgon Drive')

@section('content')
<div class="row g-3 g-md-4">

    {{-- Сайдбар --}}
    <div class="col-12 col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">
                <h6 class="fw-bold mb-3" style="font-size: 1rem;">Фильтры</h6>

                <form method="GET" action="{{ route('shop.index') }}" id="filterForm">

                    {{-- Поиск --}}
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Поиск</label>
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Название..." value="{{ request('search') }}">
                    </div>

                    {{-- Категория --}}
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Категория</label>
                        <div class="d-flex flex-column gap-1">
                            <div class="form-check">
                                <input class="form-check-input category-radio" type="radio" name="category"
                                       value="" id="cat_all"
                                       {{ !request('category') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="cat_all">Все категории</label>
                            </div>
                            @foreach($categories as $cat)
                                <div x-data="{ open: {{ request('category') == $cat->id || $cat->children->contains('id', request('category')) ? 'true' : 'false' }} }" class="mb-1">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="form-check w-100">
                                            <input class="form-check-input category-radio" type="radio" name="category"
                                                   value="{{ $cat->id }}" id="cat_{{ $cat->id }}"
                                                   {{ request('category') == $cat->id ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="cat_{{ $cat->id }}" style="cursor: pointer;">
                                                {{ $cat->name }}
                                            </label>
                                        </div>
                                        @if($cat->children->count() > 0)
                                            <button type="button" class="btn btn-sm btn-link p-0 ms-1"
                                                    @click="open = !open"
                                                    style="text-decoration: none; color: #0d6efd; font-size: 0.9rem;">
                                                <i class="bi" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
                                            </button>
                                        @endif
                                    </div>
                                    
                                    {{-- Подкатегории --}}
                                    @if($cat->children->count() > 0)
                                        <div x-show="open" class="ms-3 mt-1 ps-2 border-start" style="border-color: #dee2e6;">
                                            @foreach($cat->children as $subcat)
                                                <div class="form-check mb-1">
                                                    <input class="form-check-input category-radio" type="radio" name="category"
                                                           value="{{ $subcat->id }}" id="cat_{{ $subcat->id }}"
                                                           {{ request('category') == $subcat->id ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="cat_{{ $subcat->id }}" style="cursor: pointer;">
                                                        {{ $subcat->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Цена --}}
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Цена</label>
                        <div class="d-flex gap-2">
                            <input type="number" name="price_from" class="form-control form-control-sm"
                                   placeholder="От" value="{{ request('price_from') }}" style="font-size: 0.9rem;">
                            <input type="number" name="price_to" class="form-control form-control-sm"
                                   placeholder="До" value="{{ request('price_to') }}" style="font-size: 0.9rem;">
                        </div>
                    </div>

                    {{-- Сортировка --}}
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Сортировка</label>
                        <select name="sort" class="form-select form-select-sm" style="font-size: 0.9rem;">
                            <option value="">По умолчанию</option>
                            <option value="price_asc"  {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Цена: по возрастанию</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Цена: по убыванию</option>
                            <option value="newest"     {{ request('sort') === 'newest'     ? 'selected' : '' }}>Сначала новые</option>
                        </select>
                    </div>

                    <button class="btn btn-primary btn-sm w-100 mb-2" type="submit" style="font-size: 0.9rem;">
                        <i class="bi bi-funnel me-1"></i> <span class="d-none d-sm-inline">Применить</span>
                    </button>
                    <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-sm w-100" style="font-size: 0.9rem;">
                        <span class="d-none d-sm-inline">Сбросить</span><span class="d-sm-none">✕</span>
                    </a>
                </form>
            </div>
        </div>
    </div>

    {{-- Товары --}}
    <div class="col-12 col-lg-9">

        {{-- Шапка результатов --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <span class="text-muted" style="font-size: 0.95rem;">
                Найдено: <strong>{{ $products->total() }}</strong>
            </span>
            @if(request('search') || request('category'))
                <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size: 0.9rem;">
                    <i class="bi bi-x me-1"></i>Сбросить фильтры
                </a>
            @endif
        </div>

        @if($products->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-search fs-2 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="text-muted">Товары не найдены</h5>
                <p class="text-muted small">Попробуйте изменить параметры поиска</p>
                <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">
                    Показать все товары
                </a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-2 row-cols-lg-3 g-2 g-md-3">
               @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm" style="transition: transform .2s;"
                             onmouseenter="this.style.transform='translateY(-4px)'"
                             onmouseleave="this.style.transform='translateY(0)'">

                            {{-- Изображение с БД или заглушка --}}
                            <a href="{{ route('shop.show', $product) }}" class="text-decoration-none text-dark">
                                <div class="position-relative overflow-hidden" style="height: 140px;">
                                    @if($product->image_url)
                                        @if(filter_var($product->image_url, FILTER_VALIDATE_URL))
                                            <img src="{{ $product->image_url }}" 
                                                 class="w-100 h-100" 
                                                 loading="lazy"
                                                 style="object-fit: cover;" 
                                                 alt="{{ $product->name }}">
                                        @else
                                            <img src="{{ asset('storage/' . $product->image_url) }}" 
                                                 class="w-100 h-100" 
                                                 loading="lazy"
                                                 style="object-fit: cover;" 
                                                 alt="{{ $product->name }}">
                                        @endif
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            {{-- Берем иконку из связанной категории товара --}}
                                            <i class="bi {{ $product->category->icon }} fs-2 text-muted opacity-50"></i>
                                        </div>
                                    @endif
                                </div>
                            </a>

                            <div class="card-body d-flex flex-column p-2">
                                @if($product->category)
                                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2" style="width:fit-content; font-size: 0.65rem;">
                                        {{ $product->category->name }}
                                    </span>
                                @endif
                                <a href="{{ route('shop.show', $product) }}" class="text-decoration-none text-dark">
                                    <h6 class="card-title fw-semibold mb-1" style="font-size: 0.85rem; line-height: 1.3;">{{ substr($product->name, 0, 40) }}{{ strlen($product->name) > 40 ? '...' : '' }}</h6>
                                    <p class="card-text text-muted flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden; font-size: 0.8rem; line-height: 1.2; margin: 0.25rem 0;">
                                        {{ $product->description }}
                                    </p>
                                </a>
                                <div class="d-flex flex-column gap-2 mt-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="fw-bold text-primary" style="font-size: 0.9rem;">
                                            {{ number_format($product->price, 0, '.', ' ') }} с.
                                        </span>
                                    </div>
                                    
                                    @auth
                                    <div x-data="{ 
                                        loading: false, 
                                        success: false, 
                                        limited: {{ in_array($product->id, $limitedProductIds ?? []) ? 'true' : 'false' }} 
                                    }">
                                        <button 
                                            class="btn btn-sm w-100 shadow-sm transition-all d-flex align-items-center justify-content-center gap-2"
                                            :class="limited ? 'btn-secondary' : (success ? 'btn-success' : 'btn-primary')"
                                            :disabled="loading || limited"
                                            style="font-size: 0.9rem; padding: 0.5rem 0.75rem;"
                                            @click="
                                                loading = true;
                                                fetch('{{ route('cart.add', $product->id) }}', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                                        'Accept': 'application/json'
                                                    }
                                                })
                                                .then(async r => {
                                                    const data = await r.json();
                                                    if (r.ok) {
                                                        const badge = document.getElementById('cart-badge');
                                                        if (badge) { badge.textContent = data.cart_count; badge.style.display = 'block'; }
                                                        
                                                        limited = data.is_limited;
                                                        success = true;
                                                        setTimeout(() => success = false, 1000);
                                                    } else if (r.status === 401) {
                                                        window.location.href = '{{ route('login') }}';
                                                    } else if (r.status === 422) {
                                                        limited = true;
                                                    }
                                                })
                                                .catch(() => {
                                                    alert('Ошибка при добавлении в корзину');
                                                })
                                                .finally(() => { loading = false; })
                                            "
                                        >
                                            <span x-show="loading" class="spinner-border spinner-border-sm"></span>
                                            <i class="bi" x-show="!loading" :class="limited ? 'bi-slash-circle' : (success ? 'bi-check' : 'bi-cart-plus')" style="font-size: 0.9rem;"></i>
                                            <span class="d-none d-md-inline" x-text="limited ? 'Предел' : (success ? 'Добавлено' : 'В корзину')"></span>
                                            <span class="d-md-none" x-text="limited ? 'Лим' : (success ? '✓' : 'Корз')"></span>
                                        </button>
                                    </div>
                                    @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary shadow-sm w-100 d-flex align-items-center justify-content-center gap-2" style="font-size: 0.9rem; padding: 0.5rem 0.75rem;">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        <span class="d-none d-sm-inline">Войти</span>
                                    </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Пагинация --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        document.querySelectorAll('.category-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });
    </script>
@endpush

@endsection