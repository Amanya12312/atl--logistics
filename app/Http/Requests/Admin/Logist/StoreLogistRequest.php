<?php

namespace App\Http\Requests\Admin\Logist;

use Illuminate\Foundation\Http\FormRequest;

class StoreLogistRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            // Данные пользователя
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'          => ['nullable', 'string', 'max:20'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
            'is_active'      => ['nullable', 'boolean'],
            // Данные логиста
            'region_id'      => ['nullable', 'exists:regions,id'],
            'warehouse_id'   => ['nullable', 'exists:warehouses,id'],
            'specialization' => ['nullable', 'in:supply,routing,analytics'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Введите имя',
            'email.required'     => 'Введите email',
            'email.email'        => 'Некорректный email',
            'email.unique'       => 'Этот email уже занят',
            'password.required'  => 'Введите пароль',
            'password.min'       => 'Пароль минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'specialization.in'  => 'Недопустимая специализация',
        ];
    }
}