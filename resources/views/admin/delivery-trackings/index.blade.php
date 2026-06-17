@extends('admin.layout')

@section('title', 'Отслеживание доставок')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-geo-alt me-2"></i>Отслеживание доставок</h2>
        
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
        <th>Доставка</th>
        <th>Заказ</th>
        <th>Курьер</th>
        <th>Статус</th>
        <th>Местоположение</th> {{-- Заменили заголовок --}}
        <th>Время</th>
        <th class="text-end pe-4">Действия</th>
    </tr>
</thead>
                <tbody>
    @forelse($trackings as $tracking)
    <tr>
        <td><strong>#{{ $tracking->delivery_id }}</strong></td>
        <td>
            <a href="{{ route('admin.orders.show', $tracking->delivery->order_id) }}" class="text-decoration-none fw-bold">
                #{{ $tracking->delivery->order->id }}
            </a>
        </td>
        <td>{{ $tracking->delivery->courier?->user->name ?? 'Не назначен' }}</td>
        <td>
            <span class="badge bg-{{ $tracking->status_color }} bg-opacity-10 text-{{ $tracking->status_color }} border border-{{ $tracking->status_color }} border-opacity-25">
                {{ $tracking->status_label }}
            </span>
        </td>
        <td>
            {{-- Выводим текстовый адрес из колонки location --}}
            <div class="small fw-semibold text-dark">{{ $tracking->location ?? 'Нет данных' }}</div>
            @if($tracking->notes)
                <div class="extra-small text-muted text-truncate" style="max-width: 200px;">
                    <i class="bi bi-chat-left-text me-1"></i>{{ $tracking->notes }}
                </div>
            @endif
        </td>
        <td>
            <div class="small">{{ $tracking->created_at->format('d.m.Y') }}</div>
            <div class="extra-small text-muted">{{ $tracking->created_at->format('H:i:s') }}</div>
        </td>
        <td class="text-end pe-4">
            <div class="btn-group btn-group-sm shadow-sm">
                {{-- Добавили ссылку на Show --}}
                <a href="{{ route('admin.delivery-trackings.show', $tracking) }}" class="btn btn-white border">
                    <i class="bi bi-eye text-primary"></i>
                </a>
                <a href="{{ route('admin.delivery-trackings.edit', $tracking) }}" class="btn btn-white border">
                    <i class="bi bi-pencil text-warning"></i>
                </a>
                <form action="{{ route('admin.delivery-trackings.destroy', $tracking) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-white border" onclick="return confirm('Удалить запись?')">
                        <i class="bi bi-trash text-danger"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i> Нет данных об отслеживании
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($trackings->hasPages())
        <div class="card-footer bg-white border-top">
            {{ $trackings->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
