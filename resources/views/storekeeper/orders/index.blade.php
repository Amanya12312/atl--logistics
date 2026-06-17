@extends('storekeeper.layout')

@section('page-title', 'Заказы на сборку')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-clipboard-check me-2 text-primary"></i>Очередь на комплектацию</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">№ Заказа</th>
                        <th>Дата и время</th>
                        <th>Позиций</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th class="text-end pe-4">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                        <td>
                            <div>{{ $order->created_at->format('d.m.Y') }}</div>
                            <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-secondary">
                                {{ $order->items->count() }} тов.
                            </span>
                        </td>
                        <td>{{ number_format($order->total_amount, 2, '.', ' ') }} с.</td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Новый</span>
                            @elseif($order->status == 'picking')
                                <span class="badge bg-info text-white">В сборке</span>
                            @else
                                <span class="badge bg-secondary">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('storekeeper.orders.show', $order) }}" class="btn btn-sm btn-primary px-3">
                                {{ $order->status == 'picking' ? 'Продолжить' : 'Собрать' }} <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-emoji-smile fs-1 text-muted d-block mb-3"></i>
                            <p class="text-muted">Все заказы собраны! Можно выпить кофе.</p>
                        </td>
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