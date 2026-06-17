@extends('storekeeper.layout')

@section('content')
<div class="mb-3">
    <a href="{{ route('storekeeper.inventory.index') }}" class="text-muted text-decoration-none">
        <i class="bi bi-chevron-left small"></i> К списку проверок
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold">Сверка остатков #{{ $inventory->id }}</h5>
            <small class="text-muted">Статус: {{ $inventory->status == 'draft' ? 'В процессе' : 'Завершено' }}</small>
        </div>
        @if($inventory->status == 'draft')
            <button type="submit" form="draft-form" class="btn btn-sm btn-outline-primary">
                Сохранить черновик
            </button>
        @endif
    </div>

    <form id="draft-form" action="{{ route('storekeeper.inventory.update', $inventory) }}" method="POST">
        @csrf @method('PUT')
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-4">Товар</th>
                        <th>Система (База)</th>
                        <th style="width: 180px;">Факт (Полка)</th>
                        <th class="text-end pe-4">Разница</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventory->items as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold">{{ $item->product->name }}</div>
                            <div class="extra-small text-muted">SKU: {{ $item->product->sku }}</div>
                        </td>
                        <td class="text-muted">{{ $item->system_quantity }} шт.</td>
                        <td>
                            <input type="number" 
                                   name="items[{{ $item->id }}][actual]" 
                                   value="{{ $item->actual_quantity }}" 
                                   class="form-control form-control-sm border-primary-subtle"
                                   {{ $inventory->status !== 'draft' ? 'disabled' : '' }}>
                        </td>
                        <td class="text-end pe-4 fw-bold">
                            @if($item->difference > 0)
                                <span class="text-success">+{{ $item->difference }}</span>
                            @elseif($item->difference < 0)
                                <span class="text-danger">{{ $item->difference }}</span>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>

    @if($inventory->status == 'draft')
    <div class="card-footer bg-light py-3 d-flex justify-content-between align-items-center">
        <span class="small text-muted"><i class="bi bi-info-circle"></i> Нажмите «Завершить», чтобы обновить остатки на основном складе.</span>
        <button type="button" class="btn btn-primary" onclick="confirmComplete()">
            Завершить инвентаризацию
        </button>
    </div>
    @endif
</div>

{{-- Скрытая форма для финального проведения --}}
<form id="complete-form" action="{{ route('storekeeper.inventory.complete', $inventory) }}" method="POST" class="d-none">
    @csrf @method('PUT')
</form>

<script>
function confirmComplete() {
    if(confirm('Вы уверены? Реальные остатки на складе будут изменены согласно вашему вводу.')) {
        document.getElementById('complete-form').submit();
    }
}
</script>

<style>
    .extra-small { font-size: 0.75rem; }
    .bg-success-soft { background-color: #e6fcf5; }
    .bg-warning-soft { background-color: #fff9db; }
</style>
@endsection