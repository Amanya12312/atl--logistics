@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Добавить зону города</h1>
    <a href="{{ route('admin.city-zones.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад к списку
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.city-zones.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Название зоны города</label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="city_id" class="form-label">Город</label>
                        <select name="city_id" id="city_id" 
                                class="form-select @error('city_id') is-invalid @enderror" required>
                            <option value="">Выберите город</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('city_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="delivery_days" class="form-label">Дни доставки</label>
                        <input type="number" name="delivery_days" id="delivery_days" 
                               class="form-control @error('delivery_days') is-invalid @enderror" 
                               value="{{ old('delivery_days') }}" min="1" required>
                        @error('delivery_days')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="delivery_cost" class="form-label">Стоимость доставки (₽)</label>
                        <input type="number" name="delivery_cost" id="delivery_cost" 
                               class="form-control @error('delivery_cost') is-invalid @enderror" 
                               value="{{ old('delivery_cost') }}" step="0.01" min="0" required>
                        @error('delivery_cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="zip_code" class="form-label">Почтовый индекс</label>
                        <input type="text" name="zip_code" id="zip_code" 
                               class="form-control @error('zip_code') is-invalid @enderror" 
                               value="{{ old('zip_code') }}" maxlength="10" required>
                        @error('zip_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Сохранить зону города
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
