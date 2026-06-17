@extends('storekeeper.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Инвентаризация</h4>
    {{-- Важно: метод POST и роут store --}}
    <form action="{{ route('storekeeper.inventory.store') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Новая проверка
        </button>
    </form>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Дата создания</th>
                    <th>Кто создал</th>
                    <th>Статус</th>
                    <th class="text-end pe-4">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventories as $inv)
                <tr>
                    <td class="ps-4 text-muted">#{{ $inv->id }}</td>
                    <td>{{ $inv->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $inv->user->name }}</td>
                    <td>
                        @if($inv->status == 'completed')
                            <span class="badge bg-success-soft text-success">Проведено</span>
                        @else
                            <span class="badge bg-warning-soft text-warning">Черновик</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('storekeeper.inventory.show', $inv) }}" class="btn btn-sm btn-outline-dark">
                            {{ $inv->status == 'draft' ? 'Продолжить' : 'Просмотр' }}
                        </a>
                        @if($inv->status == 'draft')
                            <form action="{{ route('storekeeper.inventory.destroy', $inv) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить эту проверку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Удалить
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">Истории пока нет</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if($inventories->hasPages())
    <div class="card-footer bg-white border-top mt-3">
        {{ $inventories->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection