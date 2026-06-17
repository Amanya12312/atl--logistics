@extends('admin.layout')

@section('title', 'Логисты')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-diagram-2 me-2"></i>Логисты</h2>
        <a href="{{ route('admin.logists.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Добавить логиста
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
                        <th>Телефон</th>
                        <th>Регион</th>
                        <th>Склад</th>
                        <th>Специализация</th>
                        <th>Статус</th>
                        <th>Дата добавления</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logists as $logist)
                    <tr>
                        <td>
                            <strong>{{ $logist->user->name }}</strong>
                        </td>
                        <td>{{ $logist->user->email }}</td>
                        <td>{{ $logist->user->phone ?? '—' }}</td>
                        <td>
                            @if($logist->region)
                                <span class="badge bg-info">{{ $logist->region->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($logist->warehouse)
                                <span class="badge bg-secondary">{{ $logist->warehouse->name }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($logist->specialization)
                                @php
                                    $specMap = [
                                        'supply' => ['Закупки', 'primary'],
                                        'routing' => ['Маршруты', 'warning'],
                                        'analytics' => ['Аналитика', 'info']
                                    ];
                                    [$specText, $specClass] = $specMap[$logist->specialization] ?? ['Unknown', 'secondary'];
                                @endphp
                                <span class="badge bg-{{ $specClass }}">{{ $specText }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $logist->user->is_active ? 'bg-success' : 'bg-danger' }} text-white">
                                {{ $logist->user->is_active ? 'Активен' : 'Заблокирован' }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $logist->created_at->format('d.m.Y') }}</small></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.logists.edit', $logist) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.logists.destroy', $logist) }}" method="POST" style="display: inline;">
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
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i> Логисты не добавлены
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logists->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $logists->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
