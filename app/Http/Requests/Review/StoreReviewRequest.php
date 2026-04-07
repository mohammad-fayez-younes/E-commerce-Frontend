<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[\pL\s]+$/u'],
            'phone' => ['required', 'size:10', 'regex:/^[0-9]{10}$/'],
            'email' => ['require', 'email', 'max:255'],
            'subject' => ['required', 'string', 'min:10', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }
}
