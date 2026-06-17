<?php

namespace App\Http\Requests\Admin\Logist;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLogistRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        // Получаем user_id через связь logist -> user
        $userId = $this->route('logist')->user_id;

        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', "unique:users,email,{$userId}"],
            'phone'          => ['nullable', 'string', 'max:20'],
            'password'       => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active'      => ['nullable', 'boolean'],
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
            'email.unique'       => 'Этот email уже занят другим пользователем',
            'password.min'       => 'Пароль минимум 8 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ];
    }
}