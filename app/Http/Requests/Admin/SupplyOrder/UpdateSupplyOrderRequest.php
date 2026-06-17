<?php

namespace App\Http\Requests\Admin\SupplyOrder;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplyOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'expected_delivery' => 'required|date|after:order_date',
            'status' => 'required|in:draft,sent,confirmed,received,cancelled',
            'items' => 'array',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Выберите поставщика',
            'order_date.required' => 'Укажите дату заказа',
            'expected_delivery.required' => 'Укажите дату доставки',
            'expected_delivery.after' => 'Дата доставки должна быть после даты заказа',
        ];
    }
}
