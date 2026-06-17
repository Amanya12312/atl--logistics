@extends('layouts.app')

@section('title', 'Корзина')

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('cartPage', () => ({
        warehouseLoading: false,

        init() {
            window.addEventListener('update-qty', e => this.updateQty(e.detail.id, e.detail.qty));
            window.addEventListener('remove-item', e => this.removeItem(e.detail.id));
        },

        recalcTotal() {
            let sum = 0;
            document.querySelectorAll('.cart-item').forEach(el => {
                const price = parseFloat(el.dataset.price) || 0;
                const qty = parseInt(el.querySelector('input[type=number]')?.value) || 0;
                sum += price * qty;
            });
            const totalEl = document.getElementById('cart-total');
            if (totalEl) totalEl.textContent = sum.toLocaleString('ru-RU');
        },

        updateQty(id, qty) {
            fetch(`/cart/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ quantity: qty })
            })
            .then(() => location.reload()) // Перезагрузка для обновления статусов наличия из БД
            .catch(console.error);
        },

        removeItem(id) {
            fetch(`/cart/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            })
            .then(() => location.reload())
            .catch(console.error);
        },

        setWarehouse(id) {
            if (!id) return;
            this.warehouseLoading = true;
            fetch('{{ route("cart.location") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ warehouse_id: id })
            })
            .then(() => location.reload())
            .catch(() => this.warehouseLoading = false);
        }
    }));
});
</script>
@endpush

@section('content')
<div class="container py-4" x-data="cartPage">
    <h1 class="mb-4">Корзина</h1>

    {{-- Склад --}}
    <div class="card mb-4">
        <div class="card-body">
            <label class="form-label fw-semibold">Выберите склад</label>
            <select class="form-select" @change="setWarehouse($event.target.value)" :disabled="warehouseLoading">
                <option value="">Выберите город / склад</option>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}" {{ session('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                        {{ $warehouse->city?->name ?? 'Неизвестно' }} — {{ $warehouse->name }}
                    </option>
                @endforeach
            </select>
        </div>
            <div class="small text-muted mt-1 text-center mb-3">При смене склада товары из другого склада будут удалены.</div>


    </div>


    @if($cartItems->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <h3 class="mt-3">Корзина пуста</h3>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom cart-item"
                                 data-price="{{ $item->product->price }}">

                                {{-- Изображение --}}
                                <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center flex-shrink-0" style="width:80px;height:80px">
                                    @if($item->product->image_url)
                                        @if(filter_var($item->product->image_url, FILTER_VALIDATE_URL))
                                            <img src="{{ $item->product->image_url }}" class="rounded w-100 h-100" style="object-fit:cover">
                                        @else
                                            <img src="{{ asset('storage/' . $item->product->image_url) }}" class="rounded w-100 h-100" style="object-fit:cover">
                                        @endif
                                    @else
                                        <i class="bi bi-box fs-3 text-muted"></i>
                                    @endif
                                </div>

                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item->product->name }}</h6>
                                    
                                    {{-- Ошибки наличия через Attribute --}}
                                    @if(!$item->is_available)
                                        <div class="text-danger small fw-bold mt-1">
                                            @if($item->available_stock > 0)
                                                Доступно только {{ $item->available_stock }} шт.
                                            @else
                                                Товар отсутствует на этом складе
                                            @endif
                                        </div>
                                    @endif

                                    <p class="mb-0 fw-bold mt-1">
                                        {{ number_format($item->quantity * $item->product->price, 0, '.', ' ') }} с.
                                    </p>
                                </div>

                                <div class="d-flex align-items-center gap-2 ms-3">
                                    <input type="number" 
                                           x-data="{ currentQty: {{ $item->quantity }} }"
                                           x-model.number="currentQty" 
                                           @change="$dispatch('update-qty', { id: {{ $item->id }}, qty: currentQty })"
                                           class="form-control form-control-sm" style="width:70px" min="1">
                                    <button class="btn btn-sm btn-outline-danger" @click="$dispatch('remove-item', { id: {{ $item->id }} })">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Итого</h5>
                        <p class="fs-4 fw-bold text-primary">
                            <span id="cart-total">{{ number_format($cartItems->sum(fn($i) => $i->quantity * $i->product->price), 0, '.', ' ') }}</span> с.
                        </p>
                        
                        {{-- Проверка на наличие ошибок в коллекции --}}
                        @php $hasErrors = $cartItems->contains('is_available', false); @endphp

                        @if($hasErrors)
                            <div class="alert alert-danger small">
                                В корзине есть недоступные товары. Измените количество или удалите их.
                            </div>
                        @endif

                        <button class="btn btn-primary w-100" 
                                {{ $hasErrors ? 'disabled' : '' }}
                                onclick="window.location='{{ route('orders.checkout') }}'">
                            Оформить заказ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection