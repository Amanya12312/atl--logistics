@extends('admin.layout')

@section('title', 'Доставки')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-truck me-2"></i>Доставки</h2>
        <a href="{{ route('admin.deliveries.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Новая доставка
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>№</th>
                        <th>Заказ</th>
                        <th>Курьер</th>
                        <th>Склад</th>
                        <th>Статус</th>
                        <th>Адрес</th>
                        <th>ETA</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td>#{{ $delivery->id }}</td>
                            <td><a href="{{ route('admin.orders.index').'?q='.$delivery->order_id }}">#{{ $delivery->order_id }}</a></td>
                            <td>{{ $delivery->courier?->user->name ?? '-' }}</td>
                            <td>{{ $delivery->warehouse?->name ?? '-' }}</td>
                            <td>
                                @php
                                    $statusStyle = [
                                        'pending' => 'secondary',
                                        'in_transit' => 'warning',
                                        'out_for_delivery' => 'info',
                                        'delivered' => 'success',
                                        'failed' => 'danger',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusStyle[$delivery->status] ?? 'secondary' }}">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</span>
                            </td>
                            <td>{{ Str::limit($delivery->address, 40) }}</td>
                            <td>{{ optional($delivery->estimated_at)->format('d.m.Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.deliveries.show', $delivery) }}" class="btn btn-success" title="Просмотр"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.deliveries.edit', $delivery) }}" class="btn btn-warning" title="Изменить"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.deliveries.destroy', $delivery) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить доставку?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox"></i> Нет данных по доставкам
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $deliveries->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection