@extends('storekeeper.layout')

@section('title', 'Приёмка поставки #' . $supply->id)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <nav aria-label="bre    crumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('storekeeper.supplies.index') }}">Поставки</a></li>
                    <li class="breadcrumb-item active">Поставка #{{ $supply->id }}</li>
                </ol>
            </nav>

            <div class="row g-4">
                {{-- Левая колонка: Состав и адрес --}}
                <div class="col-md-7">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0">Состав поставки</h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                    {{ $supply->status_label }}
                                </span>
                            </div>
                            
                            <div class="list-group list-group-flush">
                                @foreach($supply->items as $item)
                                    <div class="list-group-item px-0 border-dashed">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <span class="fw-semibold">{{ $item->product->name }}</span>
                                                <div class="small text-muted">SKU: {{ $item->product->sku }}</div>
                                            </div>
                                            <div class="text-end">
                                                <span class="fw-bold fs-5">{{ $item->quantity }}</span>
                                                <span class="small text-muted">шт.</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="bi bi-building me-2 text-info"></i>Поставщик</h6>
                            <div class="p-3 bg-light rounded">
                                <div class="fw-bold text-dark">{{ $supply->supplier->name }}</div>
                                <div class="small text-muted">
                                    {{ $supply->supplier->city->name ?? 'Не указан' }}
                                </div>
                                <hr class="my-2">
                                <div class="small"><i class="bi bi-telephone me-1"></i> {{ $supply->supplier->phone ?? '-' }}</div>
                                <div class="small"><i class="bi bi-person me-1"></i> {{ $supply->supplier->contact ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Правая колонка: Приёмка поставки --}}
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-4">Приём товара</h6>
                            
                            @if($supply->status !== 'received')
                                <form action="{{ route('storekeeper.supplies.receive', $supply) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="mb-4">
                                        <label class="form-label small text-muted text-uppercase fw-bold">Ожидаемая дата</label>
                                        <div class="p-3 bg-light rounded">
                                            <div class="fw-bold text-dark">
                                                {{ $supply->expected_at ? $supply->expected_at->format('d.m.Y') : 'Не указана' }}
                                            </div>
                                            <div class="small text-muted mt-2">
                                                Дата заказа: {{ $supply->order_date->format('d.m.Y') }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small text-muted text-uppercase fw-bold" for="received_quantity">Получено товара</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="received_quantity" name="received_quantity" 
                                                   min="1" required placeholder="Количество">
                                            <span class="input-group-text">шт.</span>
                                        </div>
                                        <small class="text-muted d-block mt-2">Всего в поставке: {{ $supply->items->sum('quantity') }} шт.</small>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small text-muted text-uppercase fw-bold" for="notes">Примечание</label>
                                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Например: обнаружены дефекты, неполная поставка..."></textarea>
                                    </div>

                                    <div class="alert alert-info border-0 small">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Проверьте качество и количество товара перед подтверждением.
                                    </div>

                                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow">
                                        ПРИНЯТЬ ПОСТАВКУ <i class="bi bi-check-circle ms-1"></i>
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-success border-0">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <strong>Поставка получена</strong>
                                    <div class="small mt-2">
                                        Товар принят на склад и добавлен в остатки.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .border-dashed { border-style: dashed !important; }
    .cursor-pointer { cursor: pointer; }
    .form-check-input:checked + div { color: var(--bs-primary); }
</style>
@endsection