@extends('admin.layout')

@section('title', 'Склады')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2><i class="bi bi-box-seam me-2"></i>Склады</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.warehouses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Добавить склад
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Название</th>
                        <th>Адрес</th>
                        <th>Город</th>
                        <th>Регион</th>
                        <th>Главный</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($warehouses as $warehouse)
                        <tr>
                            <td><strong>{{ $warehouse->name }}</strong></td>
                            <td>{{ $warehouse->address }}</td>
                            <td>{{ $warehouse->city->name ?? 'Не указан' }}</td>
                            <td>{{ $warehouse->region->name ?? 'Не указан' }}</td>
                            <td>
                                @if($warehouse->is_main)
                                    <span class="badge bg-success">Да</span>
                                @else
                                    <span class="badge bg-secondary">Нет</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.warehouses.edit', $warehouse) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.warehouses.destroy', $warehouse) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Склады не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $warehouses->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
