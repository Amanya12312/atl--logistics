<?php

namespace App\Http\Requests\Admin\CityZone;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCityZoneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // потом можешь ограничить по ролям
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'city_id' => ['required', 'exists:cities,id'],
            'delivery_days' => ['required', 'integer', 'min:1'],
            'delivery_cost' => ['required', 'numeric', 'min:0'],
            'zip_code' => ['required', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название зоны обязательно',
            'city_id.required' => 'Город обязателен',
            'delivery_days.required' => 'Дни доставки обязательны',
            'delivery_days.integer' => 'Дни доставки должны быть числом',
            'delivery_cost.required' => 'Стоимость доставки обязательна',
            'delivery_cost.numeric' => 'Стоимость должна быть числом',
            'zip_code.required' => 'Почтовый индекс обязателен',
        ];
    }
}
