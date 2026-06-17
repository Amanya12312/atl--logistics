@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Редактировать: {{ $city->name }}</h1>
    <a href="{{ route('admin.cities.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.cities.update', $city) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Название города</label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $city->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="region_id" class="form-label">Регион</label>
                        <select name="region_id" id="region_id" 
                                class="form-select @error('region_id') is-invalid @enderror" required>
                            <option value="">Выберите регион</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" {{ old('region_id', $city->region_id) == $region->id ? 'selected' : '' }}>
                                    {{ $region->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('region_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <hr>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Обновить данные
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
