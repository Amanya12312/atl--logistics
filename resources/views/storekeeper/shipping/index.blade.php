@extends('storekeeper.layout')

@section('page-title', 'Зона отгрузки')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Отгрузка заказов</h4>
    <p class="text-muted small">Здесь находятся заказы, которые вы уже собрали. Курьеры видят их в своем приложении.</p>
</div>

<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active position-relative" id="pills-pending-tab" data-bs-toggle="pill" data-bs-target="#pills-pending" type="button">
            Ожидают курьера
            @if($pending->count() > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $pending->count() }}
                </span>
            @endif
        </button>
    </li>
    {{-- <li class="nav-item" role="presentation">
        <button class="nav-link" id="pills-assigned-tab" data-bs-toggle="pill" data-bs-target="#pills-assigned" type="button">
            За ними едут
            @if($assigned->count() > 0)
                <span class="badge bg-primary ms-1">{{ $assigned->count() }}</span>
            @endif
        </button>
    </li> --}}
    <li class="nav-item" role="presentation">
    <button class="nav-link" id="pills-picked-tab" data-bs-toggle="pill" data-bs-target="#pills-picked" type="button">
        Выдано (История)
    </button>
</li>
</ul>

<div class="tab-content" id="pills-tabContent">
    <div class="tab-pane fade show active" id="pills-pending" role="tabpanel">
        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Заказ</th>
                            <th>Клиент</th>
                            <th>Адрес</th>
                            <th>Время сбора</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pending as $item)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $item->order_id }}</td>
                            <td>{{ $item->order->user->name }}</td>
                            <td class="small">{{ $item->address }}</td>
                            <td><span class="text-muted">{{ $item->updated_at->format('H:i') }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Свободных заказов пока нет</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- <div class="tab-pane fade" id="pills-assigned" role="tabpanel">
        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Заказ</th>
                            <th>Курьер</th>
                            <th>Клиент</th>
                            <th class="text-end pe-4">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assigned as $item)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $item->order_id }}</td>
                            <td>
                                <div class="fw-bold text-primary">{{ $item->courier->user->name ?? 'Неизвестен' }}</div>
                                <small class="text-muted">{{ $item->courier->phone ?? '' }}</small>
                            </td>
                            <td>
                                <div class="small">{{ $item->order->user->name }}</div>
                                <div class="text-muted extra-small">{{ $item->address }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('storekeeper.shipping.reset', $item->id) }}" method="POST" onsubmit="return confirm('Курьер не приехал? Сбросить его?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-person-x me-1"></i> Сбросить
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Пока никто не принял заказы</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div> --}}
    <div class="tab-pane fade" id="pills-picked" role="tabpanel">
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Заказ</th>
                        <th>Курьер</th>
                        <th>Время выдачи</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pickedUp as $item)
                    <tr>
                        <td class="ps-4 text-muted">#{{ $item->order_id }}</td>
                        <td>
                            <div class="fw-bold">{{ $item->courier->user->name ?? '—' }}</div>
                        </td>
                        <td>{{ $item->updated_at->format('H:i') }}</td>
                        <td>
                            <span class="badge bg-success-soft text-success">Передано курьеру</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Сегодня еще ничего не отгружали</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<style>
    .extra-small { font-size: 0.75rem; }
    .nav-pills .nav-link.active { background-color: #0d6efd; }
</style>

@endsection