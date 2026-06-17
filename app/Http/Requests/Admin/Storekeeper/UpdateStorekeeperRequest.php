<?php

namespace App\Http\Requests\Admin\Storekeeper;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStorekeeperRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('storekeeper')->user_id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'warehouse_id' => ['required', 'exists:warehouses,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя',
            'email.required' => 'Введите email',
            'email.email' => 'Некорректный email',
            'email.unique' => 'Этот email уже занят другим пользователем',
            'password.min' => 'Пароль минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'warehouse_id.required' => 'Склад обязателен',
            'warehouse_id.exists' => 'Выбранный склад не существует',
        ];
    }
}
