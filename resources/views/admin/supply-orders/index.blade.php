@extends('admin.layout')

@section('title', 'Заказы у поставщиков')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2><i class="bi bi-clipboard-check me-2"></i>Заказы у поставщиков</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.supply-orders.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Новый заказ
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
                        <th>#</th>
                        <th>Поставщик</th>
                        <th>Склад</th>
                        <th>Дата заказа</th>
                        <th>Дата доставки</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->supplier->name ?? 'Не указан' }}</td>
                            <td>{{ $order->warehouse->name ?? 'Не указан' }}</td>
                            <td>{{ $order->order_date->format('d.m.Y') }}</td>
                            <td>{{ $order->expected_at->format('d.m.Y') }}</td>
                            <td>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
                            <td>
                                @php
                                    $statusMap = [
                                        'draft' => ['Черновик', 'secondary'],
                                        'sent' => ['Отправлен', 'primary'],
                                        'confirmed' => ['Подтверждён', 'info'],
                                        'received' => ['Получен', 'success'],
                                        'cancelled' => ['Отменён', 'danger'],
                                    ];
                                    [$label, $color] = $statusMap[$order->status] ?? [$order->status, 'secondary'];
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ $label }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.supply-orders.show', $order) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.supply-orders.edit', $order) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.supply-orders.destroy', $order) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Заказы не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
