<?php

namespace App\Http\Requests\Admin\Courier;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourierRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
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
            'email.required'        => 'Введите email',
            'email.unique'          => 'Этот email уже занят',
            'password.required'     => 'Введите пароль',
            'password.min'          => 'Пароль минимум 8 символов',
            'password.confirmed'    => 'Пароли не совпадают',
            'city_id.required'      => 'Выберите город',
            'vehicle_type.required' => 'Выберите тип транспорта',
            'vehicle_type.in'       => 'Недопустимый тип транспорта',
        ];
    }
}