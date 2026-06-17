<?php

namespace App\Http\Requests\Admin\Courier;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourierRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('courier')->user_id;

        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', "unique:users,email,{$userId}"],
            'phone'        => ['nullable', 'string', 'max:20'],
            'password'     => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active'    => ['nullable', 'boolean'],
            'city_id'      => ['required', 'exists:cities,id'],
            'zone_id'      => ['nullable', 'exists:city_zones,id'],
            'vehicle_type' => ['required', 'in:foot,bike,car,truck'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Введите имя',
            'email.unique'          => 'Этот email уже занят другим пользователем',
            'password.min'          => 'Пароль минимум 8 символов',
            'password.confirmed'    => 'Пароли не совпадают',
            'city_id.required'      => 'Выберите город',
            'vehicle_type.required' => 'Выберите тип транспорта',
        ];
    }
}