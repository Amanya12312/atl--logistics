<?php

namespace App\Http\Requests\Admin\WarehouseStock;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWarehouseStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
            'reserved' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'warehouse_id.required' => 'Выберите склад',
            'product_id.required' => 'Выберите товар',
            'quantity.required' => 'Укажите количество',
            'reserved.required' => 'Укажите зарезервировано',
        ];
    }
}
