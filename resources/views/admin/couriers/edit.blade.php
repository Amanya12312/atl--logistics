@extends('admin.layout')

@section('title', 'Редактировать курьера')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.couriers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="mb-0">Редактировать курьера</h2>
    </div>

    <form action="{{ route('admin.couriers.update', $courier) }}" method="POST">
        @csrf @method('PUT')

        <div class="row g-4"
            x-data="{
                regionId: '{{ old('region_id', $courier->city->region_id ?? '') }}',
                cityId:   '{{ old('city_id', $courier->city_id) }}',
                zoneId:   '{{ old('zone_id', $courier->zone_id) }}',
                cities:   @js($cities),
                zones:    @js($zones),
                loadingCities: false,
                loadingZones:  false,

                async onRegionChange() {
                    this.cityId = '';
                    this.zoneId = '';
                    this.cities = [];
                    this.zones  = [];

                    if (!this.regionId) return;

                    this.loadingCities = true;
                    const res = await fetch(`/admin/api/cities-by-region/${this.regionId}`);
                    this.cities = await res.json();
                    this.loadingCities = false;
                },

                async onCityChange() {
                    this.zoneId = '';
                    this.zones  = [];

                    if (!this.cityId) return;

                    this.loadingZones = true;
                    const res = await fetch(`/admin/api/zones-by-city/${this.cityId}`);
                    this.zones = await res.json();
                    this.loadingZones = false;
                },

                init() {
                    if (!this.cities.length && this.regionId) {
                        this.onRegionChange();
                    }
                }
            }"
            x-init="init()">

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-semibold">
                        <i class="bi bi-person me-2"></i>Личные данные
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Имя <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $courier->user->name) }}" placeholder="Иван Иванов">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $courier->user->email) }}" placeholder="courier@example.com">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Телефон</label>
                            <input type="text" name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $courier->user->phone) }}" placeholder="+996 700 000 000">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Пароль</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Оставьте пустым, чтобы не менять">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation"
                                class="form-control" placeholder="Повторите пароль">
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active"
                                id="is_active" value="1"
                                {{ old('is_active', $courier->user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Активен</label>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-semibold">
                        <i class="bi bi-truck me-2"></i>Рабочие параметры
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Регион <span class="text-danger">*</span></label>
                            <select
                                x-model="regionId"
                                @change="onRegionChange()"
                                class="form-select">
                                <option value="">Выберите регион</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" @selected(old('region_id', $courier->city->region_id ?? '') == $region->id)>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">Фильтрует список городов</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Город <span class="text-danger">*</span></label>
                            <select
                                name="city_id"
                                x-model="cityId"
                                @change="onCityChange()"
                                :disabled="!regionId || loadingCities"
                                class="form-select @error('city_id') is-invalid @enderror">
                                <option value="">
                                    <span x-text="loadingCities ? 'Загрузка...' : (regionId ? 'Выберите город' : 'Сначала выберите регион')"></span>
                                </option>
                                <template x-for="city in cities" :key="city.id">
                                    <option :value="city.id" x-text="city.name" :selected="city.id == (cityId || '{{ old('city_id', $courier->city_id) }}')"></option>
                                </template>
                            </select>
                            @error('city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Зона доставки</label>
                            <select
                                name="zone_id"
                                x-model="zoneId"
                                :disabled="!cityId || loadingZones"
                                class="form-select">
                                <option value="">
                                    <span x-text="loadingZones ? 'Загрузка...' : (cityId ? 'Без зоны' : 'Сначала выберите город')"></span>
                                </option>
                                <template x-for="zone in zones" :key="zone.id">
                                    <option :value="zone.id" x-text="zone.name" :selected="zone.id == (zoneId || '{{ old('zone_id', $courier->zone_id) }}')"></option>
                                </template>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Транспорт <span class="text-danger">*</span></label>
                            <select name="vehicle_type"
                                class="form-select @error('vehicle_type') is-invalid @enderror">
                                <option value="">Выберите тип</option>
                                <option value="foot"  {{ old('vehicle_type', $courier->vehicle_type) == 'foot'  ? 'selected' : '' }}>🚶 Пеший</option>
                                <option value="bike"  {{ old('vehicle_type', $courier->vehicle_type) == 'bike'  ? 'selected' : '' }}>🚲 Велосипед</option>
                                <option value="car"   {{ old('vehicle_type', $courier->vehicle_type) == 'car'   ? 'selected' : '' }}>🚗 Автомобиль</option>
                                <option value="truck" {{ old('vehicle_type', $courier->vehicle_type) == 'truck' ? 'selected' : '' }}>🚛 Грузовик</option>
                            </select>
                            @error('vehicle_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" name="is_available"
                                id="is_available" value="1"
                                {{ old('is_available', $courier->is_available) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_available">Доступен для заказов</label>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>Сохранить изменения
            </button>
            <a href="{{ route('admin.couriers.index') }}" class="btn btn-outline-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection
