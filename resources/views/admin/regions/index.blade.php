@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Регионы</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <!-- Ссылка на создание, пока без маршрута -->
        <a href="{{ route('admin.regions.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить регион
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
                        <th>Дата создания</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($regions as $region)
                        <tr>
                            <td>{{ $region->id }}</td>
                            <td><strong>{{ $region->name }}</strong></td>
                            <td>{{ $region->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.regions.edit', $region) }}" class="btn btn-sm btn-outline-secondary" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                   <form action="{{ route('admin.regions.destroy', $region) }}" method="POST" onsubmit="return confirm('Удалить регион?')">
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
                                Регионы еще не созданы.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($regions->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $regions->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
