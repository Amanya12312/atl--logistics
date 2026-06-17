@extends('admin.layout')

@section('title', 'Редактировать логиста')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.logists.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="mb-0">Редактировать логиста</h2>
    </div>

    <form action="{{ route('admin.logists.update', $logist) }}" method="POST"
          x-data="{
              regionId: '{{ old('region_id', $logist->region_id) }}',
              warehouseId: '{{ old('warehouse_id', $logist->warehouse_id) }}',
              warehouses: [],
              loadingWarehouses: false,

              async loadWarehouses(preserve = false) {
                  if (!preserve) {
                      this.warehouseId = '';
                  }
                  this.warehouses = [];

                  if (!this.regionId) return;

                  this.loadingWarehouses = true;
                  const res = await fetch(`/admin/api/warehouses-by-region/${this.regionId}`);
                  this.warehouses = await res.json();
                  this.loadingWarehouses = false;
              },

              async onRegionChange() {
                  await this.loadWarehouses();
              },

              init() {
                  if (this.regionId) {
                      this.loadWarehouses(true);
                  }
              }
          }"
          x-init="init()">

        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-semibold">
                        <i class="bi bi-person me-2"></i>Личные данные
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Имя <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $logist->user->name) }}" placeholder="Иван Иванов">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $logist->user->email) }}" placeholder="logist@example.com">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Телефон</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $logist->user->phone) }}" placeholder="+7 900 000 00 00">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Новый пароль</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Оставьте пустым, если не хотите менять">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Повторите пароль">
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                   value="1" {{ old('is_active', $logist->user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Активен</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-semibold">
                        <i class="bi bi-gear-wide-connected me-2"></i>Рабочие параметры
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Регион</label>
                            <select name="region_id" x-model="regionId" @change="onRegionChange()"
                                    class="form-select @error('region_id') is-invalid @enderror">
                                <option value="">Выберите регион</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" @selected(old('region_id', $logist->region_id) == $region->id)>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('region_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Склад</label>
                            <select name="warehouse_id" x-model="warehouseId"
                                    class="form-select @error('warehouse_id') is-invalid @enderror"
                                    :disabled="!regionId || loadingWarehouses">
                                <option value="">
                                    <span x-text="loadingWarehouses ? 'Загрузка...' : (regionId ? 'Выберите склад' : 'Сначала выберите регион')"></span>
                                </option>
                                <template x-for="warehouse in warehouses" :key="warehouse.id">
                                    <option :value="warehouse.id" x-text="warehouse.name"></option>
                                </template>
                            </select>
                            @error('warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Специализация</label>
                            <select name="specialization" class="form-select @error('specialization') is-invalid @enderror">
                                <option value="">Не указана</option>
                                <option value="supply" @selected(old('specialization', $logist->specialization) == 'supply')>Закупки</option>
                                <option value="routing" @selected(old('specialization', $logist->specialization) == 'routing')>Маршруты</option>
                                <option value="analytics" @selected(old('specialization', $logist->specialization) == 'analytics')>Аналитика</option>
                            </select>
                            @error('specialization')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-2"></i>Сохранить
            </button>
            <a href="{{ route('admin.logists.index') }}" class="btn btn-outline-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection
