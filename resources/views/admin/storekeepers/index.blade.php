@extends('admin.layout')

@section('title', 'Кладовщики')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-check me-2"></i>Кладовщики</h2>
        <a href="{{ route('admin.storekeepers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Назначить кладовщика
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Регион</th>
                        <th>Склад</th>
                        <th>Дата назначения</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($storekeepers as $storekeeper)
                    <tr>
                        <td>
                            <strong>{{ $storekeeper->user->name }}</strong>
                        </td>
                        <td>{{ $storekeeper->user->email }}</td>
                        <td>
                            @if($storekeeper->warehouse && $storekeeper->warehouse->region)
                                <span class="badge bg-info">{{ $storekeeper->warehouse->region->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $storekeeper->warehouse->name }}</td>
                        <td><small class="text-muted">{{ $storekeeper->created_at->format('d.m.Y') }}</small></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.storekeepers.edit', $storekeeper) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.storekeepers.destroy', $storekeeper) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i> Кладовщики не назначены
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($storekeepers->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $storekeepers->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
