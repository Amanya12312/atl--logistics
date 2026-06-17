@extends('storekeeper.layout')

@section('page-title', 'Панель склада: ' . $warehouse->name)

@section('content')

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card shadow-sm border-0">
            <i class="bi bi-box2 text-primary"></i>
            <h6 class="text-muted">Товаров в наличии</h6>
            <div class="number">{{ number_format($totalItems) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card shadow-sm border-0">
            <i class="bi bi-exclamation-triangle text-danger"></i>
            <h6 class="text-muted">Критический остаток</h6>
            <div class="number text-danger">{{ $lowStockCount }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card shadow-sm border-0">
            <i class="bi bi-download text-success"></i>
            <h6 class="text-muted">Ожидаемые поставки</h6>
            <div class="number">{{ $pendingSupplies }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card shadow-sm border-0">
            <i class="bi bi-clipboard-check text-warning"></i>
            <h6 class="text-muted">Заказы на сборку</h6>
            <div class="number">{{ $pendingOrders }}</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-clock-history me-2"></i> Последние изменения остатков
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Товар</th>
                            <th>SKU</th>
                            <th>Остаток</th>
                            <th>Обновлено</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentStocks as $stock)
                        <tr>
                            <td><strong>{{ $stock->product->name }}</strong></td>
                            <td><code class="text-dark">{{ $stock->product->sku ?? '—' }}</code></td>
                            <td>
                                {{ $stock->quantity }} шт 
                                @if($stock->reserved > 0)
                                    <small class="text-muted">(резерв: {{ $stock->reserved }})</small>
                                @endif
                            </td>
                            <td><small>{{ $stock->updated_at->diffForHumans() }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        {{-- АЛЬТЕРНАТИВА ТЕМПЕРАТУРЕ: Информация о текущем складе --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-geo-alt me-2"></i> Локация склада
            </div>
            <div class="card-body">
                <h5 class="card-title text-primary">{{ $warehouse->name }}</h5>
                <p class="card-text mb-1"><i class="bi bi-map me-2"></i>{{ $warehouse->address }}</p>
                <p class="card-text"><i class="bi bi-building me-2"></i>Город ID: {{ $warehouse->city_id }}</p>
                
                <div class="alert alert-info py-2 mb-0 mt-3">
                    <small>
                        <strong>Тип:</strong> {{ $warehouse->is_main ? 'Центральный распределитель' : 'Региональный склад' }}
                    </small>
                </div>
            </div>
        </div>
        
        {{-- Профиль сотрудника --}}
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-person-badge me-2"></i> Ответственный смены
            </div>
            <div class="card-body text-center py-4">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-person fs-2 text-secondary"></i>
                </div>
                <h5>{{ Auth::user()->name }}</h5>
                <p class="text-muted small">{{ Auth::user()->email }}</p>
                <hr>
                <div class="text-start">
                    <small class="text-muted d-block">Ваш ID: #{{ Auth::user()->id }}</small>
                    <small class="text-muted d-block">Вход выполнен: {{ now()->format('H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection