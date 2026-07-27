<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],

            'products' => ['required', 'array'],

            'products.*.product_id' => [
                'nullable',
                'exists:products,id',
            ],

            'products.*.quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }
}
