@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Категории</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <!-- Ссылка на создание, пока без маршрута -->
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Добавить категорию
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
                        <th>Слаг (URL)</th>
                        <th>Дата создания</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><code class="text-muted">{{ $category->icon_bs ?? '—' }}</code></td>
                            <td>{{ $category->created_at->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                   <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Удалить категорию?')">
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
                                Категории еще не созданы.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $categories->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
