<?php

namespace App\Http\Requests\Admin\DeliveryTracking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryTrackingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

  public function rules(): array
{
    return [
        'delivery_id' => 'required|exists:deliveries,id',
        // Заменяем GPS на текстовый адрес
        'location'    => 'required|string|max:255', 
        'status'      => 'required|in:picked_up,in_transit,out_for_delivery,delivered,failed',
        // Исправил с 'notes' на 'note' (согласно твоей модели)
        'note'        => 'nullable|string|max:1000', 
    ];
}

public function messages(): array
{
    return [
        'delivery_id.required' => 'Доставка обязательна',
        'delivery_id.exists'   => 'Выбранная доставка не существует',
        
        'location.required'    => 'Местоположение (адрес или склад) обязательно',
        'location.string'      => 'Местоположение должно быть текстом',
        'location.max'         => 'Адрес слишком длинный (макс. 255 символов)',
        
        'status.required'      => 'Статус обязателен',
        'status.in'            => 'Выбранный статус недействителен',
        
        'note.max'             => 'Примечание не должно превышать 1000 символов',
    ];
}
}
