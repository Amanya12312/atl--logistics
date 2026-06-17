@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Все заказы</h1>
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
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Сумма</th>
                        <th>Город</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>
                                <div>{{ $order->user->name ?? 'Гость' }}</div>
                                <small class="text-muted">{{ $order->phone }}</small>
                            </td>
                            <td class="fw-bold text-nowrap">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</td>
                            <td>
                                @if($order->zone)
                                    {{ $order->zone->city->name }}, {{ $order->zone->name }}
                                @elseif($order->address && $order->address->city)
                                    {{ $order->address->city->name }} {{ $order->address->zone ? ', ' . $order->address->zone->name : '' }}
                                @else
                                    <span class="text-muted">Не указана</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $order->statusColor }} p-2">
                                    {{ $order->statusLabel }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Удалить заказ навсегда?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Заказов пока нет.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection