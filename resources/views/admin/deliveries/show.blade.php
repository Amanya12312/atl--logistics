@extends('admin.layout')

@section('title', 'Доставка #' . $delivery->id)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-truck me-2"></i>Доставка #{{ $delivery->id }}</h2>
        <div class="btn-group">
            <a href="{{ route('admin.deliveries.edit', $delivery) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Редактировать</a>
            <a href="{{ route('admin.deliveries.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Назад</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Основное</h5>
                    <table class="table">
                        <tr><th>Заказ</th><td>#{{ $delivery->order_id }} ({{ $delivery->order->user->name ?? '-' }})</td></tr>
                        <tr><th>Курьер</th><td>{{ $delivery->courier?->user->name ?? '-' }}</td></tr>
                        <tr><th>Склад</th><td>{{ $delivery->warehouse?->name ?? '-' }}</td></tr>
                        <tr><th>Статус</th><td>{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</td></tr>
                        <tr><th>Трек-номер</th><td>{{ $delivery->tracking_number ?? '-' }}</td></tr>
                        <tr><th>Адрес</th><td>{{ $delivery->address }}</td></tr>
                        <tr><th>ETA</th><td>{{ optional($delivery->estimated_at)->format('d.m.Y H:i') ?? '-' }}</td></tr>
                        <tr><th>Дата доставки</th><td>{{ optional($delivery->delivered_at)->format('d.m.Y H:i') ?? '-' }}</td></tr>
                        <tr><th>Примечания</th><td>{{ $delivery->notes ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection