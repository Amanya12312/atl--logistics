<?php

namespace App\Http\Requests\Admin\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => 'required|exists:orders,id',
            'tracking_number' => 'nullable|string|max:255',
            'status' => 'required|in:pending,in_transit,out_for_delivery,delivered,failed',
            'carrier' => 'nullable|string|max:255',
            'address' => 'required|string|max:1024',
            'estimated_at' => 'nullable|date',
            'delivered_at' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
            'courier_id' => 'nullable|exists:couriers,id',
            'warehouse_id' => 'nullable|exists:warehouses,id',
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.required' => 'Заказ обязателен',
            'order_id.exists' => 'Выбранный заказ не существует',
            'address.required' => 'Адрес обязателен',
            'status.required' => 'Статус обязателен',
            'status.in' => 'Недопустимый статус',
        ];
    }
}
