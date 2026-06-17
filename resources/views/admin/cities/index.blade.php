@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Города</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <!-- Ссылка на создание, пока без маршрута -->
        <a href="{{ route('admin.cities.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить город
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
                        <th>Регион</th>
                        <th>Дата создания</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cities as $city)
                        <tr>
                            <td>{{ $city->id }}</td>
                            <td><strong>{{ $city->name }}</strong></td>
                            <td>{{ $city->region->name }}</td>
                            <td>{{ $city->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-sm btn-outline-secondary" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                   <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" onsubmit="return confirm('Удалить город?')">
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
                                Города еще не созданы.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($cities->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $cities->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
