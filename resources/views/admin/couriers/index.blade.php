@extends('admin.layout')

@section('title', 'Курьеры')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2><i class="bi bi-person-check me-2"></i>Курьеры</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.couriers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Добавить курьера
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
                        <th>Пользователь</th>
                        <th>Город</th>
                        <th>Зона</th>
                        <th>Транспорт</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($couriers as $courier)
                        <tr>
                            <td>{{ $courier->user->name ?? 'Не указан' }}</td>
                            <td>{{ $courier->city->name ?? 'Не указан' }}</td>
                            <td>{{ $courier->zone->name ?? 'Не указана' }}</td>
                            <td>{{ $courier->vehicle }}</td>
                            <td>
                                <a href="{{ route('admin.couriers.edit', $courier) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.couriers.destroy', $courier) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Курьеры не найдены
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $couriers->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
