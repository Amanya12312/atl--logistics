@extends('storekeeper.layout')

@section('page-title', 'Складской учёт: ' . $warehouse->name)

@section('content')

{{-- Панель фильтров --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('storekeeper.stock.index') }}" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Поиск по названию или SKU..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Применить</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('storekeeper.inventory.index') }}" class="btn btn-outline-secondary w-100">Сброс</a>
            </div>
        </form>
    </div>
</div>

{{-- Таблица остатков --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Товар</th>
                        <th>Категория</th>
                        <th>SKU</th>
                        <th>Остаток</th>
                        <th>Резерв</th>
                        <th>Доступно</th>
                        <th class="text-end pe-4">Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                        <tr class="{{ $stock->isLow ? 'table-danger-subtle' : '' }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if($stock->product->image_url)
                                        @if(filter_var($stock->product->image_url, FILTER_VALIDATE_URL))
                                            <img src="{{ $stock->product->image_url }}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('storage/'. $stock->product->image_url) }}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                        @endif
                                    @else
                                        <img src="{{ asset('img/no-image.png') }}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                    @endif
                                    <div class="fw-bold">{{ $stock->product->name }}</div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $stock->product->category->name }}</span></td>
                            <td><code class="text-dark">{{ $stock->product->sku }}</code></td>
                            <td>{{ $stock->quantity }} шт</td>
                            <td class="text-muted">{{ $stock->reserved }} шт</td>
                            <td class="fw-bold {{ $stock->availableQuantity <= 0 ? 'text-danger' : '' }}">
                                {{ $stock->availableQuantity }} шт
                            </td>
                            <td class="text-end pe-4">
                                @if($stock->isLow)
                                    <span class="badge bg-danger">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Мало
                                    </span>
                                @else
                                    <span class="badge bg-success">Норма</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Товары не найдены. Попробуйте изменить параметры поиска.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($stocks->hasPages())
    <div class="card-footer bg-white border-top">
        {{ $stocks->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@endif

@endsection