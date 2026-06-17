@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Зоны городов</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <!-- Ссылка на создание, пока без маршрута -->
        <a href="{{ route('admin.city-zones.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить зону Города
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th>Название</th>
                        <th>Город</th>
                        <th>Дни доставки</th>
                        <th>Стоимость</th>
                        <th>Почтовый индекс</th>
                        <th>Дата создания</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                        @forelse($zones as $zone)
                        <tr>
                            <td>{{ $zone->id }}</td>
                            <td><strong>{{ $zone->name }}</strong></td>
                            <td>{{ $zone->city->name }}</td>
                            <td><span class="badge bg-info">{{ $zone->delivery_days }} дн</span></td>
                            <td>{{ number_format($zone->delivery_cost, 2, '.', ' ') }} ₽</td>
                            <td><code>{{ $zone->zip_code }}</code></td>
                            <td>{{ $zone->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.city-zones.edit', $zone) }}" class="btn btn-sm btn-outline-secondary" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                   <form action="{{ route('admin.city-zones.destroy', $zone) }}" method="POST" onsubmit="return confirm('Удалить зону города?')">
                                        @csrf
                                        @method('DELETE')
                                     <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить" >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                   </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Зоны городов еще не созданы.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($zones->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $zones->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
