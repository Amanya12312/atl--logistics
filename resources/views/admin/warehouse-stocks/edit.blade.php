@extends('admin.layout')

@section('title', 'Редактировать остаток товара')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Редактировать остаток товара</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.warehouse-stocks.update', $warehouse_stock) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Склад *</label>
                            <select name="warehouse_id" class="form-control @error('warehouse_id') is-invalid @enderror">
                                <option value="">Выберите склад</option>
                                @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected($warehouse_stock->warehouse_id == $warehouse->id)>
                                        {{ $warehouse->name }} ({{ $warehouse->city->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('warehouse_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Товар *</label>
                            <select name="product_id" class="form-control @error('product_id') is-invalid @enderror">
                                <option value="">Выберите товар</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" @selected($warehouse_stock->product_id == $product->id)>
                                        {{ $product->name }} ({{ number_format($product->price, 0, ',', ' ') }} ₽)
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Количество *</label>
                                <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                                       min="0" value="{{ old('quantity', $warehouse_stock->quantity) }}">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Зарезервировано *</label>
                                <input type="number" name="reserved" class="form-control @error('reserved') is-invalid @enderror"
                                       min="0" value="{{ old('reserved', $warehouse_stock->reserved) }}">
                                @error('reserved')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Доступно:</strong> <span id="available">{{ $warehouse_stock->available_quantity }}</span> шт.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Сохранить
                            </button>
                            <a href="{{ route('admin.warehouse-stocks.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-2"></i>Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="quantity"], input[name="reserved"]').forEach(el => {
    el.addEventListener('input', function() {
        const qty = parseInt(document.querySelector('input[name="quantity"]').value) || 0;
        const reserved = parseInt(document.querySelector('input[name="reserved"]').value) || 0;
        document.getElementById('available').textContent = qty - reserved;
    });
});
</script>
@endsection
