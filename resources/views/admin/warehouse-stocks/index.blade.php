@extends('admin.layout')

@section('title', 'Остатки товаров на складах')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2><i class="bi bi-boxes me-2"></i>Остатки товаров на складах</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.warehouse-stocks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Добавить остаток
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Склад</th>
                        <th>Товар</th>
                        <th>Всего</th>
                        <th>Зарезервировано</th>
                        <th>Доступно</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                        <tr>
                            <td><strong>{{ $stock->warehouse->name ?? 'Не указан' }}</strong></td>
                            <td>{{ $stock->product->name ?? 'Не указан' }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td>{{ $stock->reserved }}</td>
                            <td>
                                <span class="badge bg-info">{{ $stock->available_quantity }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.warehouse-stocks.edit', $stock) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.warehouse-stocks.destroy', $stock) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Остатки не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $stocks->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
