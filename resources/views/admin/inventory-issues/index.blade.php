@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Проблемы на складе</h1>
</div>

{{-- ВОТ ОН, РОДИМЫЙ. Вставляй сюда --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID / Дата</th>
                        <th>Склад и Объем</th>
                        <th>Статус</th>
                        <th class="text-end pe-4">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($issues as $issue)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">#{{ $issue->id }}</div>
                                <small class="text-muted">{{ $issue->created_at->format('d.m.Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="text-muted">Склад:</span> 
                                    <span class="fw-semibold text-dark">{{ $issue->warehouse->name ?? 'Не привязан' }}</span>
                                </div>
                                <div>
                                    <span class="text-muted">Кол-во в заказе:</span>
                                    {{-- Вытягиваем количество конкретного товара из айтемов заказа --}}
                                    <span class="badge bg-light text-dark border">
                                        {{ $issue->order->items->where('product_id', $issue->product_id)->first()->quantity ?? 0 }} шт.
                                    </span>
                                </div>
                            </td>
                            <td>
                                {{-- Юзаем современные аксессоры из модели (status_class и status_label) --}}
                                <span class="badge bg-{{ $issue->status_class }}">
                                    {{ $issue->status_label }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.inventory-issues.show', $issue) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-search me-1"></i> Просмотр
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-check-all fs-1 d-block mb-2"></i>
                                Активных проблем не обнаружено
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Если у тебя есть пагинация --}}
<div class="mt-4">
    @if(is_object($issues) && method_exists($issues, 'links'))
        {{ $issues->withQueryString()->links('pagination::bootstrap-5') }}
    @endif
</div>

@endsection