@extends('admin.layout')

@section('title', 'Детали перемещения #' . $tracking->id)

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('admin.delivery-trackings.index') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Назад к списку
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Информация о перемещении</h5>
                        <span class="text-muted small">ID записи: #{{ $tracking->id }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Текущий статус</label>
                            <h4 class="fw-bold">{{ $tracking->status_label }}</h4> {{-- Переменная из логики выше --}}
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Время фиксации</label>
                            <h4 class="fw-bold">{{ $tracking->created_at?->format('d.m.Y H:i:s') ?? 'Время не указано' }}</h4>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted d-block">Местоположение (Текстовый адрес)</label>
                            <div class="p-3 bg-light rounded border fs-5 fw-semibold">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                {{ $tracking->location ?? 'Адрес не указан' }}
                            </div>
                        </div>
                        @if($tracking->notes)
                            <div class="col-12">
                                <label class="small text-muted d-block">Примечание/Комментарий</label>
                                <div class="p-3 border rounded">
                                    {{ $tracking->notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold">Связанные данные</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="small text-muted d-block">Заказ:</label>
                        <a href="{{ route('admin.orders.show', $tracking->delivery->order_id) }}" class="fw-bold text-decoration-none">
                            Заказ #{{ $tracking->delivery->order->id }} <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted d-block">Курьер:</label>
                        <span class="fw-bold text-dark">
                            <i class="bi bi-person-badge me-1"></i>
                            {{ $tracking->delivery->courier->user->name ?? 'Не назначен' }}
                        </span>
                    </div>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.delivery-trackings.edit', $tracking) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i> Редактировать
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection