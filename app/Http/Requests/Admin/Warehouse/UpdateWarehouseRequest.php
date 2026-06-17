<?php

namespace App\Http\Requests\Admin\Warehouse;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'city_id' => 'required|exists:cities,id',
            'region_id' => 'required|exists:regions,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'is_main' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'city_id.required' => 'Выберите город',
            'region_id.required' => 'Выберите регион',
            'name.required' => 'Укажите название',
            'address.required' => 'Укажите адрес',
        ];
    }
}
