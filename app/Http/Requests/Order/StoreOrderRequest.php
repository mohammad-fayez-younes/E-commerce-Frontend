<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

use function Symfony\Component\Translation\t;

class StoreOrderRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('products')) {
            $this->merge([
                'products' => json_decode($this->products, true),
            ]);
        }
    }
    
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'digits:10'],
            'note' => ['nullable', 'string', 'min:5', 'max:1000'],
            'products' => ['required', 'array'],
            'products.*.id' => ['required', 'integer'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
