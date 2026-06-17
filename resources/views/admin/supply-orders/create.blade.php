@extends('admin.layout')
@section('title', 'Создать заказ у поставщика')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.supply-orders.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="mb-0">Создать заказ у поставщика</h2>
    </div>

    <div class="card"
         x-data="{
             products: @js($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'price' => $p->price, 'sku' => $p->sku, 'category_id' => $p->category_id, 'category' => $p->category?->name])),
             categories: @js($categories),
             items: @js(old('items', []))?.length ? @js(old('items', [])) : [{ product_id: '', quantity: 1, price: '', search: '', categoryFilter: '', open: false, dropdownTop: 0, dropdownLeft: 0, dropdownWidth: 320 }],

             addItem() {
                 this.items.push({ product_id: '', quantity: 1, price: '', search: '', categoryFilter: '', open: false, dropdownTop: 0, dropdownLeft: 0, dropdownWidth: 320 });
             },

             removeItem(index) {
                 this.items.splice(index, 1);
             },

             filteredProducts(item) {
                 return this.products.filter(p => {
                     const matchCat = !item.categoryFilter || p.category_id == item.categoryFilter;
                     const matchSearch = !item.search || p.name.toLowerCase().includes(item.search.toLowerCase()) || (p.sku && p.sku.toLowerCase().includes(item.search.toLowerCase()));
                     return matchCat && matchSearch;
                 });
             },

             openDropdown(index, event) {
                 this.items.forEach((it, i) => { if (i !== index) it.open = false; });
                 const rect = event.target.getBoundingClientRect();
                 this.items[index].dropdownTop = rect.bottom + window.scrollY;
                 this.items[index].dropdownLeft = rect.left + window.scrollX;
                 this.items[index].dropdownWidth = rect.width;
                 this.items[index].open = true;
             },

             selectProduct(index, product) {
                 this.items[index].product_id = product.id;
                 this.items[index].price = product.price;
                 this.items[index].search = product.name;
                 this.items[index].open = false;
             },

             onProductChange(index) {
                 const product = this.products.find(p => p.id == this.items[index].product_id);
                 if (product) {
                     this.items[index].price = product.price;
                     this.items[index].search = product.name;
                 }
             },

             get total() {
                 return this.items.reduce((sum, item) => {
                     return sum + ((parseInt(item.quantity) || 0) * (parseFloat(item.price) || 0));
                 }, 0);
             }
         }"
         @click.window="items.forEach(i => i.open = false)">
        <div class="card-body">
            <form action="{{ route('admin.supply-orders.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Поставщик <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                            <option value="">Выберите поставщика</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Склад <span class="text-danger">*</span></label>
                        <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror">
                            <option value="">Выберите склад</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }} ({{ $warehouse->city->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Дата заказа <span class="text-danger">*</span></label>
                        <input type="date" name="order_date" class="form-control @error('order_date') is-invalid @enderror"
                               value="{{ old('order_date', date('Y-m-d')) }}">
                        @error('order_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Ожидаемая доставка <span class="text-danger">*</span></label>
                        <input type="date" name="expected_delivery" class="form-control @error('expected_delivery') is-invalid @enderror"
                               value="{{ old('expected_delivery') }}">
                        @error('expected_delivery')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Статус <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach(['draft' => 'Черновик', 'sent' => 'Отправлен', 'confirmed' => 'Подтверждён', 'received' => 'Получен', 'cancelled' => 'Отменён'] as $val => $label)
                                <option value="{{ $val }}" {{ old('status', 'draft') == $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Товары в заказе</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" @click="addItem()">
                        <i class="bi bi-plus-lg me-1"></i>Добавить товар
                    </button>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Товар</th>
                                <th style="width: 120px">Количество</th>
                                <th style="width: 150px">Цена за ед.</th>
                                <th style="width: 150px">Сумма</th>
                                <th style="width: 60px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td style="min-width:320px">
                                        <div class="position-relative">
                                            <div class="d-flex gap-2 mb-2">
                                                <select
                                                    x-model="item.categoryFilter"
                                                    @change="item.search = ''; item.product_id = ''; item.open = false"
                                                    class="form-select form-select-sm">
                                                    <option value="">Все категории</option>
                                                    <template x-for="cat in categories" :key="cat.id">
                                                        <option :value="cat.id" x-text="cat.name"></option>
                                                    </template>
                                                </select>
                                            </div>

                                            <input
                                                type="text"
                                                x-model="item.search"
                                                @focus="openDropdown(index, $event)"
                                                @input="openDropdown(index, $event); item.product_id = ''"
                                                @click.stop
                                                placeholder="Поиск по названию или SKU..."
                                                class="form-control form-control-sm">

                                            <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">

                                            <template x-teleport="body">
                                                <div
                                                    x-show="item.open && filteredProducts(item).length > 0"
                                                    @click.stop
                                                    :style="`position:absolute; top:${item.dropdownTop}px; left:${item.dropdownLeft}px; width:${item.dropdownWidth}px; z-index:9999; background:white; border:1px solid #dee2e6; border-radius:6px; box-shadow:0 4px 16px rgba(0,0,0,0.15); max-height:220px; overflow-y:auto; overflow-x:hidden;`">
                                                    <template x-for="product in filteredProducts(item)" :key="product.id">
                                                        <div
                                                            @click="selectProduct(index, product)"
                                                            :style="`padding:8px 14px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f1f1; background:${item.product_id == product.id ? '#0d6efd' : 'white'}; color:${item.product_id == product.id ? 'white' : 'inherit'};`"
                                                            @mouseenter="if(item.product_id != product.id) $el.style.background='#f8f9fa'"
                                                            @mouseleave="if(item.product_id != product.id) $el.style.background='white'">
                                                            <div>
                                                                <div style="font-weight:600" x-text="product.name"></div>
                                                                <div style="font-size:12px;opacity:0.7" x-text="product.sku ? 'SKU: ' + product.sku : ''"></div>
                                                            </div>
                                                            <div style="font-size:13px;margin-left:12px;white-space:nowrap"
                                                                x-text="parseFloat(product.price).toLocaleString('ru') + ' ₽'">
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>

                                                <div
                                                    x-show="item.open && item.search && filteredProducts(item).length === 0"
                                                    :style="`position:absolute; top:${item.dropdownTop}px; left:${item.dropdownLeft}px; width:${item.dropdownWidth}px; z-index:9999; background:white; border:1px solid #dee2e6; border-radius:6px; box-shadow:0 4px 16px rgba(0,0,0,0.15); padding:10px 14px; font-size:13px; color:#6c757d;`">
                                                    Ничего не найдено
                                                </div>
                                            </template>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number"
                                            :name="`items[${index}][quantity]`"
                                            x-model="item.quantity"
                                            min="1"
                                            class="form-control form-control-sm">
                                    </td>
                                    <td>
                                        <input type="number"
                                            :name="`items[${index}][price]`"
                                            x-model="item.price"
                                            min="0" step="0.01"
                                            class="form-control form-control-sm">
                                    </td>
                                    <td class="text-end fw-semibold"
                                        x-text="((parseInt(item.quantity) || 0) * (parseFloat(item.price) || 0)).toLocaleString('ru') + ' ₽'">
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            @click="removeItem(index)"
                                            x-show="items.length > 1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="3" class="text-end fw-bold">Итого:</td>
                                <td class="text-end fw-bold text-primary"
                                    x-text="total.toLocaleString('ru') + ' ₽'"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-2"></i>Создать заказ
                    </button>
                    <a href="{{ route('admin.supply-orders.index') }}" class="btn btn-outline-secondary">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection