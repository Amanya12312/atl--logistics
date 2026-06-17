@extends('admin.layout')
@section('title', 'Панель управления')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 mb-0">Панель управления</h1>
    <span class="text-muted small">{{ now()->format('d.m.Y, H:i') }}</span>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-people-fill text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Пользователи</div>
                    <div class="fw-bold fs-4">{{ number_format($stats['users']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-box-seam-fill text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Активных товаров</div>
                    <div class="fw-bold fs-4">{{ number_format($stats['products']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-bag-check-fill text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Заказов сегодня</div>
                    <div class="fw-bold fs-4">{{ $stats['orders_today'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Мало на складе</div>
                    <div class="fw-bold fs-4">{{ $stats['low_stock'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 p-3">
                    <i class="bi bi-truck text-info fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Доставок в пути</div>
                    <div class="fw-bold fs-4">{{ $stats['deliveries_active'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-secondary bg-opacity-10 p-3">
                    <i class="bi bi-clock-history text-secondary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Ожидают обработки</div>
                    <div class="fw-bold fs-4">{{ $stats['orders_pending'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-bicycle text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Курьеров доступно</div>
                    <div class="fw-bold fs-4">{{ $stats['couriers'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-person-badge text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Кладовщиков</div>
                    <div class="fw-bold fs-4">{{ $stats['storekeepers'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- Последние заказы --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">Последние заказы</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">
                    Все заказы
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">№</th>
                            <th>Клиент</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Доставка</th>
                            <th class="pe-3">Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                    class="text-decoration-none fw-semibold">
                                    #{{ $order->id }}
                                </a>
                            </td>
                            <td>{{ $order->user?->name ?? '—' }}</td>
                            <td class="fw-semibold">
                                {{ number_format($order->total_amount, 0, '.', ' ') }} ₽
                            </td>
                            <td>
                                <span class="badge bg-{{ $order->status_color }}-subtle text-{{ $order->status_color }} border border-{{ $order->status_color }}-subtle">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td>
                                @if($order->delivery)
                                    <span class="badge bg-{{ $order->delivery->status_color }}-subtle text-{{ $order->delivery->status_color }} border border-{{ $order->delivery->status_color }}-subtle">
                                        {{ $order->delivery->status_label }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="pe-3 text-muted small">
                                {{ $order->created_at->format('d.m.Y H:i') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox me-2"></i>Заказов пока нет
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Товары с низким остатком --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-exclamation-triangle text-danger me-1"></i>
                    Заканчиваются на складе
                </h6>
                <a href="{{ route('admin.warehouse-stocks.index') }}" class="btn btn-sm btn-outline-danger">
                    Все остатки
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($lowStockProducts as $stock)
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <div style="min-width: 0">
                        <div class="fw-semibold text-truncate small">
                            {{ $stock->product->name }}
                        </div>
                        <div class="text-muted" style="font-size: 11px">
                            {{ $stock->warehouse->name }}, {{ $stock->warehouse->city->name }}
                        </div>
                    </div>
                    <div class="ms-2 flex-shrink-0">
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                            {{ $stock->quantity - $stock->reserved }} шт.
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-check-circle text-success me-2"></i>Всё в норме
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- Графики --}}
<div class="row g-4 mb-4 mt-2">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-graph-up text-primary me-2"></i>Продажи за 7 дней
                </h6>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-truck text-info me-2"></i>Статусы доставок
                </h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="deliveryChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-trophy text-warning me-2"></i>Топ-5 товаров по продажам
                </h6>
            </div>
            <div class="card-body">
                <canvas id="topProductsChart" height="160"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-speedometer2 text-success me-2"></i>KPI логистики
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 rounded bg-success bg-opacity-10">
                            <div class="fs-3 fw-bold text-success">{{ $avgDeliveryTime ? round($avgDeliveryTime) . ' ч' : '—' }}</div>
                            <div class="small text-muted">Ср. время доставки</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 rounded bg-primary bg-opacity-10">
                            <div class="fs-3 fw-bold text-primary">{{ $successPercent }}%</div>
                            <div class="small text-muted">Успешных доставок</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 rounded bg-warning bg-opacity-10">
                            <div class="fs-3 fw-bold text-warning">{{ $stats['orders_pending'] }}</div>
                            <div class="small text-muted">В обработке</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 rounded bg-danger bg-opacity-10">
                            <div class="fs-3 fw-bold text-danger">{{ $stats['low_stock'] }}</div>
                            <div class="small text-muted">Критично на складе</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
const gridColor = () => isDark() ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.07)';
const textColor = () => isDark() ? '#8b90a8' : '#6c757d';

const salesChart = new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: @json($salesLabels),
        datasets: [
            {
                label: 'Заказы',
                data: @json($salesOrders),
                backgroundColor: 'rgba(79,142,247,0.8)',
                borderRadius: 6,
                yAxisID: 'y',
            },
            {
                label: 'Выручка (₽)',
                data: @json($salesRevenue),
                type: 'line',
                borderColor: '#3ecf8e',
                backgroundColor: 'rgba(62,207,142,0.1)',
                tension: 0.4,
                fill: true,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { labels: { color: textColor() } } },
        scales: {
            x: { ticks: { color: textColor() }, grid: { color: gridColor() } },
            y: { ticks: { color: textColor() }, grid: { color: gridColor() }, title: { display: true, text: 'Заказы', color: textColor() } },
            y1: { position: 'right', ticks: { color: textColor() }, grid: { display: false }, title: { display: true, text: 'Выручка', color: textColor() } },
        }
    }
});

new Chart(document.getElementById('deliveryChart'), {
    type: 'doughnut',
    data: {
        labels: @json($deliveryLabels),
        datasets: [{
            data: @json($deliveryCounts),
            backgroundColor: ['#4f8ef7','#3ecf8e','#f0a040','#f7594f','#7c5cfc','#8b90a8','#17a2b8'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { color: textColor(), padding: 10, font: { size: 11 } } } }
    }
});

new Chart(document.getElementById('topProductsChart'), {
    type: 'bar',
    data: {
        labels: @json($topProducts->pluck('name')),
        datasets: [{
            label: 'Продано (шт.)',
            data: @json($topProducts->pluck('total_qty')),
            backgroundColor: ['#4f8ef7','#3ecf8e','#f0a040','#f7594f','#7c5cfc'],
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: textColor() }, grid: { color: gridColor() } },
            y: { ticks: { color: textColor() }, grid: { display: false } },
        }
    }
});

document.getElementById('themeToggle')?.addEventListener('click', () => {
    setTimeout(() => {
        Object.values(Chart.instances).forEach(chart => {
            if (chart.options.plugins?.legend?.labels) chart.options.plugins.legend.labels.color = textColor();
            if (chart.options.scales?.x) { chart.options.scales.x.ticks.color = textColor(); chart.options.scales.x.grid.color = gridColor(); }
            if (chart.options.scales?.y) { chart.options.scales.y.ticks.color = textColor(); chart.options.scales.y.grid.color = gridColor(); }
            chart.update();
        });
    }, 400);
});
</script>
@endpush
@endsection