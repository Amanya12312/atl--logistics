@extends('admin.layout')

@section('title', 'Редактировать отслеживание')

@section('content')
<div class="container-fluid">
    {{-- Исправили переменную на $tracking --}}
    <h2 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Редактировать отслеживание # {{ $tracking->id }}</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.delivery-trackings.update', $tracking) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Доставка *</label>
                            <select name="delivery_id" class="form-control @error('delivery_id') is-invalid @enderror">
                                <option value="">Выберите доставку</option>
                                @foreach($deliveries as $delivery)
                                    <option value="{{ $delivery->id }}" @selected($tracking->delivery_id == $delivery->id)>
                                        #{{ $delivery->id }} — Заказ #{{ $delivery->order->id ?? '?' }} ({{ $delivery->courier?->user->name ?? 'Курьер не назначен' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('delivery_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Местоположение (Адрес/Склад) *</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                                   value="{{ old('location', $tracking->location) }}" placeholder="Например: Склад №1, ул. Промышленная 4">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Текстовое описание места, где находится заказ.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Статус *</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="picked_up" @selected($tracking->status == 'picked_up')>Забран со склада</option>
                                <option value="in_transit" @selected($tracking->status == 'in_transit')>В пути</option>
                                <option value="out_for_delivery" @selected($tracking->status == 'out_for_delivery')>У курьера (на доставке)</option>
                                <option value="delivered" @selected($tracking->status == 'delivered')>Доставлено</option>
                                <option value="failed" @selected($tracking->status == 'failed')>Ошибка доставки</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Примечание</label>
                            <textarea name="note" class="form-control @error('note') is-invalid @enderror" 
                                      rows="3" placeholder="Доп. информация...">{{ old('note', $tracking->note) }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 border-top pt-3">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>Сохранить изменения
                            </button>
                            <a href="{{ route('admin.delivery-trackings.index') }}" class="btn btn-light border">
                                Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-bold">Метаданные</h6>
                </div>
                <div class="card-body small">
                    <div class="mb-2"><strong>ID записи:</strong> #{{ $tracking->id }}</div>
                    <div class="mb-2">
                        <strong>Создано:</strong><br>
                        {{ $tracking->created_at?->format('d.m.Y H:i') ?? '—' }}
                    </div>
                    <div>
                        <strong>Последнее обновление:</strong><br>
                        {{ $tracking->updated_at?->format('d.m.Y H:i') ?? '—' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection