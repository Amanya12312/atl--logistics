@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Добавить категорию</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Назад к списку
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Название категории</label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="icon_bs" class="form-label">Иконка (Bootstrap Icon class)</label>
                        <input type="text" name="icon_bs" id="icon_bs" 
                               class="form-control @error('icon_bs') is-invalid @enderror" 
                               value="{{ old('icon_bs') }}" placeholder="например: bi-tag">
                        <div class="form-text">Введите название класса из <a href="https://getbootstrap.com" target="_blank">Bootstrap Icons</a></div>
                        @error('icon_bs')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Сохранить категорию
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
