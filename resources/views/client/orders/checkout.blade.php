@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
<div class="row justify-content-center" x-data="checkoutApp()">
    <div class="col-lg-8">
        <h4 class="fw-bold mb-4"><i class="bi bi-bag-check me-2"></i>Оформление заказа</h4>

        <div class="row g-4">
            {{-- Левая колонка: Форма --}}
            <div class="col-md-7">
                <div class="alert alert-info small mb-3">
                    Доставка в г. <strong>{{ $selectedWarehouse->city->name }}</strong> (склад: {{ $selectedWarehouse->name }}).
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Данные доставки</h6>

                        {{-- Выбор существующего адреса --}}
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Адрес доставки <span class="text-danger">*</span></label>
                            <select class="form-select" x-model="form.address_id">
                                <option value="">Выберите сохраненный адрес</option>
                                @foreach($addresses as $address)
                                    <option value="{{ $address->id }}">
                                        {{ $address->address }} {{ $address->zone ? "({$address->zone->name})" : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="text-danger small mt-1" x-show="errors.address_id" x-text="errors.address_id"></div>
                            
                            <div class="small mt-2">
                                <a href="#" @click.prevent="showNewAddress = !showNewAddress" class="text-decoration-none">
                                    <i class="bi" :class="showNewAddress ? 'bi-dash-circle' : 'bi-plus-circle'"></i> 
                                    <span x-text="showNewAddress ? 'Отменить добавление' : 'Добавить новый адрес'"></span>
                                </a>
                            </div>
                        </div>

                        {{-- Форма нового адреса --}}
                        <div x-show="showNewAddress" x-transition class="border rounded p-3 mb-3 bg-light">
                            <h6 class="mb-3">Новый адрес в г. {{ $selectedWarehouse->city->name }}</h6>
                            
                            <div class="mb-2">
                                <label class="small fw-semibold">Район / Зона <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" x-model="newAddress.zone_id">
                                    <option value="">Выберите зону доставки</option>
                                    @foreach($cityZones as $zone)
                                        <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="small fw-semibold">Улица, дом, кв. <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" 
                                       x-model="newAddress.address" 
                                       placeholder="например: ул. Ленина, д. 5, кв. 12">
                            </div>

                            <div class="mt-3">
                                <button class="btn btn-sm btn-primary" @click="addNewAddress()" :disabled="loading">
                                    Сохранить адрес
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Телефон <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" x-model="form.phone" placeholder="+996 ___ __ __ __" @input="
                            let digits = $event.target.value.replace(/\D/g, '').slice(3);
                            let d = digits.split('');
                            let formatted = '+996';
                                if (d.length > 0) formatted += ' ' + d.slice(0,3).join('');
                                if (d.length > 3) formatted += ' ' + d.slice(3,5).join('');
                                if (d.length > 5) formatted += ' ' + d.slice(5,7).join('');
                                if (d.length > 7) formatted += ' ' + d.slice(7,9).join('');
                            form.phone = formatted;
                            $nextTick(() => $event.target.value = formatted);
">
                            <div class="text-danger small mt-1" x-show="errors.phone" x-text="errors.phone"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Комментарий к заказу</label>
                            <textarea class="form-control" x-model="form.notes" rows="2" placeholder="Ориентиры, код домофона..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Правая колонка: Итог --}}
            <div class="col-md-5">
                <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Ваш заказ</h6>
                        
                        @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                <span class="text-truncate me-2">{{ $item->product->name }} × {{ $item->quantity }}</span>
                                <span class="fw-semibold">{{ number_format($item->product->price * $item->quantity, 0, '.', ' ') }} с.</span>
                            </div>
                        @endforeach

                        <hr>
                        <div class="d-flex justify-content-between fw-bold mb-3">
                            <span>Итого:</span>
                            <span class="text-primary fs-5">{{ number_format($cartItems->sum(fn($i) => $i->quantity * $i->product->price), 0, '.', ' ') }} с.</span>
                        </div>

                        <div class="alert alert-danger small py-2" x-show="errorMsg" x-text="errorMsg"></div>

                        <button class="btn btn-primary w-100 py-2 fw-bold" @click="submit()" :disabled="loading || {{ $cartItems->isEmpty() ? 'true' : 'false' }}">
                            <span x-show="!loading">Оформить заказ</span>
                            <span x-show="loading" class="spinner-border spinner-border-sm"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function checkoutApp() {
    return {
        form: { address_id: '', phone: '+996', notes: '' },
        newAddress: { 
            city_id: '{{ $currentCityId }}', 
            zone_id: '', 
            address: '' 
        },
        showNewAddress: false,
        errors: {},
        errorMsg: '',
        loading: false,

        validate() {
            this.errors = {};
            if (!this.form.address_id) this.errors.address_id = 'Выберите адрес доставки';
            if (!this.form.phone) this.errors.phone = 'Укажите телефон';
            return Object.keys(this.errors).length === 0;
        },

        async addNewAddress() {
            if (!this.newAddress.address || !this.newAddress.zone_id) {
                alert('Заполните адрес и выберите зону');
                return;
            }
            this.loading = true;
            try {
                const res = await fetch('{{ route('profile.addresses.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.newAddress),
                });
                const data = await res.json();
                if (data.success) {
                    location.reload(); 
                } else {
                    alert(data.message || 'Ошибка валидации');
                }
            } catch (e) {
                alert('Ошибка сети');
            } finally {
                this.loading = false;
            }
        },

        async submit() {
            if (!this.validate()) return;
            this.loading = true;
            this.errorMsg = '';

            try {
                const res = await fetch('{{ route('orders.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                if (data.success) {
                    window.location.href = '{{ route('orders.index') }}';
                } else {
                    this.errorMsg = data.message || 'Ошибка оформления';
                }
            } catch (e) {
                this.errorMsg = 'Ошибка сети';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endpush