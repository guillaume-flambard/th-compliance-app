<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by controller
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:13', 'unique:companies,tax_id'],
            'registration_number' => ['nullable', 'string', 'max:255', 'unique:companies,registration_number'],
            'registered_capital' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'thai_shareholders' => ['required', 'integer', 'min:0'],
            'foreign_shareholders' => ['required', 'integer', 'min:0'],
            'structure_type' => [
                'required',
                Rule::in(['thai_limited', 'boi_promoted', 'fbl', 'treaty_of_amity']),
            ],
            'metadata' => ['nullable', 'array'],
            'metadata.married_to_thai' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Company name is required',
            'registered_capital.required' => 'Registered capital is required',
            'registered_capital.min' => 'Registered capital cannot be negative',
            'thai_shareholders.required' => 'Number of Thai shareholders is required',
            'foreign_shareholders.required' => 'Number of foreign shareholders is required',
            'structure_type.required' => 'Company structure type is required',
            'structure_type.in' => 'Invalid company structure type selected',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'tax_id' => 'Tax ID',
            'registration_number' => 'registration number',
            'registered_capital' => 'registered capital',
            'thai_shareholders' => 'Thai shareholders count',
            'foreign_shareholders' => 'foreign shareholders count',
            'structure_type' => 'company structure',
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set initial employee counts to 0 for new companies
        $this->merge([
            'thai_employees' => 0,
            'foreign_employees' => 0,
            'ratio_compliant' => false,
        ]);
    }
}
