@extends('storekeeper.layout')

@section('page-title', 'Сборка заказа #' . $order->id)

@section('content')

<div class="mb-3">
    <a href="{{ route('storekeeper.orders.index') }}" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Вернуться к списку заказов
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Лист комплектации</h5>
                <span class="badge bg-primary">Всего позиций: {{ $order->items->count() }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Товар</th>
                            <th>SKU / Артикул</th>
                            <th>Количество</th>
                            <th class="text-center pe-4">Собрано</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if($item->product->image_url)
                                        @if(filter_var($item->product->image_url, FILTER_VALIDATE_URL))
                                            <img src="{{ $item->product->image_url }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <img src="{{ asset('storage/'.$item->product->image_url) }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        @endif
                                    @else
                                        <img src="{{ asset('img/no-image.png') }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->product->name }}</div>
                                        <small class="text-muted">Категория: {{ $item->product->category->name ?? '—' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><code class="text-dark fw-bold fs-6">{{ $item->product->sku }}</code></td>
                            <td>
                                <span class="fs-5 fw-bold text-primary">{{ $item->quantity }}</span> 
                                <small class="text-muted">шт.</small>
                            </td>
                            <td class="text-center pe-4">
                                <div class="form-check d-inline-block">
                                    <input class="form-check-input" type="checkbox" style="width: 25px; height: 25px; cursor: pointer;" {{ $order->status == 'picking' ? '' : 'disabled' }}>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white py-4 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#issueModal">
                    <i class="bi bi-exclamation-triangle me-1"></i> Сообщить о нехватке
                </button>

                @if($order->status == 'pending')
                    <form action="{{ route('storekeeper.orders.start', $order->id) }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-play-fill me-1"></i> Начать сборку
                        </button>
                    </form>
                @elseif($order->status == 'picking')
                    <form action="{{ route('storekeeper.orders.complete', $order->id) }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="bi bi-check2-all me-1"></i> Завершить сборку
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0"><i class="bi bi-truck me-2"></i>Доставка</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small d-block">Получатель</label>
                    <span class="fw-bold">{{ $order->user->name }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Телефон</label>
                    <span class="fw-bold">{{ $order->phone }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Адрес</label>
                    <span class="fw-bold small">{{ $order->delivery->address ?? 'Адрес не указан' }}</span>
                </div>
                @if($order->notes)
                <div class="alert alert-warning mb-0 mt-3 p-2">
                    <small><strong>Заметка:</strong> {{ $order->notes }}</small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Модалка --}}
<div class="modal fade" id="issueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('storekeeper.orders.issue', $order->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Сообщить о проблеме</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Внимание: при отправке отчета сборка всего заказа будет приостановлена.</p>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Причина</label>
                        <select name="reason" class="form-select">
                            <option value="missing">Товара нет на месте (недостача)</option>
                            <option value="damaged">Товар поврежден / Брак</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Комментарий</label>
                        <textarea name="comment" class="form-control" rows="4" required placeholder="Укажите подробности..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-danger">Отправить отчет</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection