@extends('admin.layout')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Контроль инвентаризаций</h3>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Склад</th>
                    <th>Дата</th>
                    <th>Кладовщик</th>
                    <th>Статус</th>
                    <th class="text-end pe-4">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inventories as $inv)
                <tr>
                    <td class="ps-4 text-muted">#{{ $inv->id }}</td>
                    <td class="fw-bold">{{ $inv->warehouse->name }}</td>
                    <td>{{ $inv->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $inv->user->name }}</td>
                    <td>
                        @if($inv->status == 'completed')
                            <span class="badge bg-success">Завершено</span>
                        @else
                            <span class="badge bg-secondary">Черновик</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.inventory.show', $inv) }}" class="btn btn-sm btn-primary">Проверить</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection