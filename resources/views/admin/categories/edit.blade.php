@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Редактировать: {{ $category->name }}</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Название категории</label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $category->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="icon_bs" class="form-label">Иконка (Bootstrap Icon class)</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi {{ $category->icon_bs ?? 'bi-question-circle' }}"></i>
                            </span>
                            <input type="text" name="icon_bs" id="icon_bs" 
                                   class="form-control @error('icon_bs') is-invalid @enderror" 
                                   value="{{ old('icon_bs', $category->icon_bs) }}">
                        </div>
                        <div class="form-text">Текущая иконка отображается слева в поле.</div>
                        @error('icon_bs')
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
