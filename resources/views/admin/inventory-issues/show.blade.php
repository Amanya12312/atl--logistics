@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2 mb-0">Проблема #{{ $issue->id }}</h1>
        <small class="text-muted">
            {{ $issue->created_at?->format('d.m.Y H:i') ?? 'Дата не указана' }}
        </small>
    </div>
    <a href="{{ route('admin.inventory-issues.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Назад
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header fw-semibold bg-light py-3">
                <i class="bi bi-exclamation-triangle me-2 text-danger"></i>Информация о проблеме
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Статус</label>
                        {{-- Вызов аксессоров из модели --}}
                        <span class="badge bg-{{ $issue->status_class }} p-2">
                            {{ $issue->status_label }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Причина</label>
                        <span class="badge bg-warning text-dark p-2">
                            {{ ucfirst(str_replace('_', ' ', $issue->reason)) }}
                        </span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small d-block mb-1">Комментарий кладовщика</label>
                    <div class="bg-light border rounded p-3 italic">
                        {{ $issue->comment ?: 'Комментарий отсутствует' }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Кем сообщено</label>
                        <span class="fw-bold">{{ $issue->reporter->name ?? 'Админ / Система' }}</span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Склад (Локация)</label>
                        <span class="fw-bold text-primary">{{ $issue->warehouse->name ?? 'Неизвестно' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header fw-semibold bg-light py-3">
                <i class="bi bi-cart-check me-2"></i>Состав заказа #{{ $issue->order->id ?? '???' }}
            </div>
            <div class="card-body p-0">
                @if($issue->order && $issue->order->items->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Товар</th>
                                    <th class="text-center" style="width: 200px;">Кол-во</th>
                                    <th class="text-end pe-4">Действие</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($issue->order->items as $item)
                                    <tr class="{{ $item->product_id == $issue->product_id ? 'table-warning' : '' }}">
                                        <td class="ps-4">
                                            <div class="fw-bold">{{ $item->product->name }}</div>
                                            <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                        </td>
                                        <td class="text-center">
                                            @if(in_array($issue->status, ['open', 'in_progress']))
                                                <form action="{{ route('admin.inventory-issues.update-item-quantity', [$issue, $item->id]) }}" method="POST" class="input-group input-group-sm">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" class="form-control" min="1">
                                                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i></button>
                                                </form>
                                            @else
                                                <span class="fw-bold fs-6">{{ $item->quantity }} шт.</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            @if(in_array($issue->status, ['open', 'in_progress']))
                                                <form action="{{ route('admin.inventory-issues.remove-item', [$issue, $item->id]) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить товар из заказа?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header fw-semibold bg-light py-3">
                <i class="bi bi-person me-2 text-primary"></i>Данные клиента
            </div>
            <div class="card-body text-center py-4">
                <div class="mb-2 fs-5 fw-bold">{{ $issue->order->user->name ?? 'Гость' }}</div>
                <div class="text-muted"><i class="bi bi-telephone me-2"></i>{{ $issue->order->phone ?? '—' }}</div>
                <hr>
                <div class="small text-muted mb-1 text-uppercase">Общая сумма</div>
                <div class="fs-4 fw-bold text-dark">{{ number_format($issue->order->total_amount ?? 0, 0, '.', ' ') }} ₽</div>
            </div>
        </div>

        @if(in_array($issue->status, ['open', 'in_progress']))
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <form action="{{ route('admin.inventory-issues.resolve', $issue) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100 py-2">
                            <i class="bi bi-check-lg me-2"></i>Решить проблему
                        </button>
                    </form>

                    <form action="{{ route('admin.inventory-issues.cancel', $issue) }}" method="POST" onsubmit="return confirm('Отменить весь заказ полностью?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-x-circle me-2"></i>Аннулировать заказ
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection