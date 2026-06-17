@extends('layouts.app')

@section('title', 'Dashboard Логиста')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>
                Панель управления логиста
            </h2>
        </div>
    </div>

    @if($deliveryStats->isEmpty())
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Внимание!</strong> Профиль логиста не найден или не связан со складом. Обратитесь к администратору.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['icon' => 'bi-box-seam', 'color' => 'primary', 'label' => 'Всего доставок', 'value' => $deliveryStats->sum() ?? 0],
                ['icon' => 'bi-hourglass-split', 'color' => 'warning', 'label' => 'В ожидании', 'value' => $deliveryStats['pending'] ?? 0],
                ['icon' => 'bi-arrow-right-circle', 'color' => 'info', 'label' => 'В процессе', 'value' => ($deliveryStats['assigned'] ?? 0) + ($deliveryStats['picked_up'] ?? 0) + ($deliveryStats['in_transit'] ?? 0)],
                ['icon' => 'bi-check-circle', 'color' => 'success', 'label' => 'Доставлено', 'value' => $deliveryStats['delivered'] ?? 0],
                ['icon' => 'bi-x-circle', 'color' => 'danger', 'label' => 'Ошибки', 'value' => $deliveryStats['failed'] ?? 0],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="fs-3 text-{{ $stat['color'] }} mb-2">
                            <i class="bi {{ $stat['icon'] }}"></i>
                        </div>
                        <small class="text-muted d-block mb-1">{{ $stat['label'] }}</small>
                        <div class="fs-4 fw-bold">{{ $stat['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <!-- Zone Statistics -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-map me-2 text-primary"></i>
                        Статистика по зонам
                    </h5>
                    
                    @if($zoneStatistics->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Зона</th>
                                        <th class="text-center">Всего</th>
                                        <th class="text-center">Ожидание</th>
                                        <th class="text-center">Процесс</th>
                                        <th class="text-center">Доставлено</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($zoneStatistics as $zoneStat)
                                        <tr>
                                            <td>
                                                <strong>{{ $zoneStat['zone']?->name ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $zoneStat['zone']?->city->name ?? '' }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ $zoneStat['count'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-warning text-dark">{{ $zoneStat['pending'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ $zoneStat['assigned'] + $zoneStat['in_transit'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $zoneStat['delivered'] }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Доставок по зонам нет
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Courier KPI -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-people me-2 text-primary"></i>
                        KPI курьеров
                    </h5>

                    @if($courierKPI->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Курьер</th>
                                        <th class="text-center">Зона</th>
                                        <th class="text-center">Всего</th>
                                        <th class="text-center">Выполнено</th>
                                        <th class="text-center">В процессе</th>
                                        <th class="text-center">%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($courierKPI as $kpi)
                                        <tr>
                                            <td>
                                                <strong>{{ $kpi['courier']->user->name ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $kpi['courier']->vehicle_type }}</small>
                                            </td>
                                            <td class="text-center">
                                                <small>{{ $kpi['zone']?->name ?? 'N/A' }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ $kpi['total_deliveries'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $kpi['completed'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $kpi['in_progress'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                         style="width: {{ $kpi['completion_rate'] }}%"
                                                         aria-valuenow="{{ $kpi['completion_rate'] }}" 
                                                         aria-valuemin="0" aria-valuemax="100">
                                                        {{ $kpi['completion_rate'] }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Курьеров не найдено
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Active Deliveries -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-truck me-2 text-primary"></i>
                        Активные доставки
                    </h5>

                    @if($activeDeliveries->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Заказ</th>
                                        <th>Клиент</th>
                                        <th>Адрес</th>
                                        <th>Зона</th>
                                        <th>Курьер</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeDeliveries as $delivery)
                                        <tr>
                                            <td>
                                                <strong>#{{ $delivery->order->id }}</strong>
                                            </td>
                                            <td>
                                                <small>{{ $delivery->order->user->name ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $delivery->order->address->address ?? $delivery->address }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $delivery->order->zone?->name ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $delivery->courier?->user->name ?? 'Не назначен' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $delivery->status_color }} bg-opacity-10 text-{{ $delivery->status_color }} border border-{{ $delivery->status_color }} border-opacity-25">
                                                    {{ $delivery->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $delivery->created_at->locale('ru')->isoFormat('D MMM HH:mm') }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $activeDeliveries->links() }}
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Активных доставок нет
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
