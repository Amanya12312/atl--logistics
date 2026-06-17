@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Товары</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg"></i> Добавить товар
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Фото</th>
                        <th>Название / SKU</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Статус</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td style="width: 80px;">
                                @if($product->image_url)
                                    @if(filter_var($product->image_url, FILTER_VALIDATE_URL))
                                        <img src="{{ $product->image_url }}" class="rounded border" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <img src="{{ asset('storage/' . $product->image_url) }}" class="rounded border" style="width: 50px; height: 50px; object-fit: cover;">
                                    @endif
                                @else
                                    <div class="bg-light rounded border text-center text-muted" style="width: 50px; height: 50px; line-height: 50px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div><strong>{{ $product->name }}</strong></div>
                                <small class="text-muted text-uppercase">{{ $product->sku }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $product->category->name ?? 'Без категории' }}</span></td>
                            <td>{{ number_format($product->price, 2) }} ₽</td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success">Активен</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary">Черновик</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Удалить товар?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Товары не найдены.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
