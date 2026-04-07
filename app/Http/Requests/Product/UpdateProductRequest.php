<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'min:5', 'max:1000'],
            'category_id' => ['required', 'integer'],
            'imagepath' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}
