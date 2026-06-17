@extends('admin.layout')

@section('title', 'Редактировать поставщика')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Редактировать поставщика</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Название компании *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   placeholder="ООО Поставка" value="{{ old('name', $supplier->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Контактное лицо *</label>
                            <input type="text" name="contact" class="form-control @error('contact') is-invalid @enderror"
                                   placeholder="Иван Иванов" value="{{ old('contact', $supplier->contact) }}">
                            @error('contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Телефон *</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="+7 (999) 000-00-00" value="{{ old('phone', $supplier->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Сохранить
                            </button>
                            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-2"></i>Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
