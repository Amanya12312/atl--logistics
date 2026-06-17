@extends('admin.layout')

@section('title', 'Редактировать доставку')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Редактировать доставку #{{ $delivery->id }}</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.deliveries.update', $delivery) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Заказ *</label>
                            <select name="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                                <option value="">Выберите заказ</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" @selected(old('order_id', $delivery->order_id) == $order->id)>
                                        #{{ $order->id }}: {{ $order->user->name ?? 'Неизвестно' }} ({{ number_format($order->total_amount,2,'.',' ') }} ₽)
                                    </option>
                                @endforeach
                            </select>
                            @error('order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Курьер</label>
                                <select name="courier_id" class="form-select @error('courier_id') is-invalid @enderror">
                                    <option value="">Не назначен</option>
                                    @foreach($couriers as $courier)
                                        <option value="{{ $courier->id }}" @selected(old('courier_id', $delivery->courier_id) == $courier->id)>{{ $courier->user->name ?? '-' }}</option>
                                    @endforeach
                                </select>
                                @error('courier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Склад</label>
                                <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror">
                                    <option value="">Не выбран</option>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected(old('warehouse_id', $delivery->warehouse_id) == $warehouse->id)>{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                                @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Статус *</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="pending" @selected(old('status', $delivery->status) == 'pending')>Ожидает</option>
                                <option value="in_transit" @selected(old('status', $delivery->status) == 'in_transit')>В пути</option>
                                <option value="out_for_delivery" @selected(old('status', $delivery->status) == 'out_for_delivery')>На доставке</option>
                                <option value="delivered" @selected(old('status', $delivery->status) == 'delivered')>Доставлено</option>
                                <option value="failed" @selected(old('status', $delivery->status) == 'failed')>Не удалось</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Адрес *</label>
                            <input type="text" name="address" value="{{ old('address', $delivery->address) }}" class="form-control @error('address') is-invalid @enderror" required>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Трек-номер</label>
                            <input type="text" name="tracking_number" value="{{ old('tracking_number', $delivery->tracking_number) }}" class="form-control @error('tracking_number') is-invalid @enderror">
                            @error('tracking_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Дата доставки (ETA)</label>
                                <input type="datetime-local" name="estimated_at" value="{{ old('estimated_at', optional($delivery->estimated_at)->format('Y-m-d\TH:i')) }}" class="form-control @error('estimated_at') is-invalid @enderror">
                                @error('estimated_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Дата фактической доставки</label>
                                <input type="datetime-local" name="delivered_at" value="{{ old('delivered_at', optional($delivery->delivered_at)->format('Y-m-d\TH:i')) }}" class="form-control @error('delivered_at') is-invalid @enderror">
                                @error('delivered_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Примечания</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $delivery->notes) }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Обновить</button>
                        <a href="{{ route('admin.deliveries.index') }}" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection