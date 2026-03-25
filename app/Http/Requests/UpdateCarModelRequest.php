<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarModelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'model_name' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1990', 'max:2030'],
            'status' => ['required', 'string', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Please select a brand.',
            'brand_id.exists' => 'The selected brand is invalid.',
            'model_name.required' => 'The model name is required.',
            'year.required' => 'The year is required.',
            'status.in' => 'Status must be active or inactive.',
        ];
    }
}
