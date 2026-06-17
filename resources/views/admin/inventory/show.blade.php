@extends('admin.layout')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.inventory.index') }}" class="text-muted text-decoration-none">← Назад к списку</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Отчет об инвентаризации #{{ $inventory->id }}</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <p class="text-muted mb-1">Склад</p>
                <h6>{{ $inventory->warehouse->name }}</h6>
            </div>
            <div class="col-md-4">
                <p class="text-muted mb-1">Проверяющий</p>
                <h6>{{ $inventory->user->name }}</h6>
            </div>
            <div class="col-md-4">
                <p class="text-muted mb-1">Дата закрытия</p>
                <h6>{{ $inventory->updated_at->format('d.m.Y H:i') }}</h6>
            </div>
        </div>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Товар</th>
                    <th class="text-center">Было в системе</th>
                    <th class="text-center">Стало по факту</th>
                    <th class="text-center">Разница</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inventory->items as $item)
                <tr class="{{ $item->difference != 0 ? 'table-warning' : '' }}">
                    <td>
                        <strong>{{ $item->product->name }}</strong><br>
                        <small class="text-muted">{{ $item->product->sku }}</small>
                    </td>
                    <td class="text-center">{{ $item->system_quantity }}</td>
                    <td class="text-center">{{ $item->actual_quantity }}</td>
                    <td class="text-center fw-bold">
                        @if($item->difference > 0)
                            <span class="text-success">+{{ $item->difference }}</span>
                        @elseif($item->difference < 0)
                            <span class="text-danger">{{ $item->difference }}</span>
                        @else
                            <span class="text-muted">0</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection