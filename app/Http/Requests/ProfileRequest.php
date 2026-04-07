<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'       => ['nullable', 'string', 'min:3', 'max:50'],
            'last_name'        => ['nullable', 'string', 'min:3', 'max:50'],
            'phone'            => ['nullable', 'string', 'digits:10', 'regex:/^[0-9]{10}$/'],
            'current_password' => ['nullable', 'string', 'min:8'],
            'password'         => ['nullable', 'string', 'confirmed', 'min:8'],
        ];
    }
}
