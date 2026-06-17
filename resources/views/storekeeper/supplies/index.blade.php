@extends('storekeeper.layout') {{-- Твой основной лейаут --}}

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Приёмка поставок</h1>
            <p class="text-muted mb-0 small">Управление входящими товарами на склад: <strong>{{ Auth::user()->storekeeper->warehouse->name }}</strong></p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">ID / Дата</th>
                            <th>Поставщик</th>
                            <th>Товаров</th>
                            <th>Статус</th>
                            <th class="text-end pe-4">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supplies as $supply)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">#{{ $supply->id }}</div>
                                    <div class="text-muted extra-small">{{ $supply->created_at->format('d.m.Y H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $supply->supplier->name }}</div>
                                    <div class="small text-muted">{{ $supply->supplier->phone }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">
                                        {{ $supply->items->count() }} поз. / {{ $supply->items->sum('quantity') }} шт.
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $supply->status_color }} bg-opacity-10 text-{{ $supply->status_color }} border border-{{ $supply->status_color }} border-opacity-25">
                                        {{ $supply->status_label }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('storekeeper.supplies.show', $supply) }}" class="btn btn-sm btn-primary shadow-sm px-3">
                                        <i class="bi bi-box-seam me-1"></i> Детали
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-2 text-muted opacity-25 d-block mb-3"></i>
                                    <span class="text-muted">Активных поставок не найдено</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($supplies->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $supplies->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection