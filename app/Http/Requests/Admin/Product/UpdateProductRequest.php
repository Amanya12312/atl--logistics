<?php

namespace App\Http\Requests\Admin\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
      
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'min_quantity' => ['nullable', 'integer', 'min:0'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products')->ignore($this->route('product'))
            ],
            'image_url' => ['nullable'],
            'image_url_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'image_url_text' => ['nullable', 'string', 'url', 'max:2000'],
            'is_active' => ['sometimes'],
        ];
    }
}