<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLicenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by controller/policy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::in([
                    'hotel_type_1',
                    'hotel_type_2',
                    'hotel_type_3',
                    'hotel_type_4',
                    'non_hotel_accommodation',
                    'work_permit',
                    'food_license',
                    'liquor_license',
                    'entertainment_license',
                    'building_permit',
                ]),
            ],
            'license_number' => ['nullable', 'string', 'max:255'],
            'issued_at' => ['nullable', 'date'],
            'expires_at' => ['required', 'date', 'after:today'],
            'rooms' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'metadata' => ['nullable', 'array'],
            'metadata.max_guests' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'type.required' => 'License type is required',
            'type.in' => 'Invalid license type selected',
            'expires_at.required' => 'Expiry date is required',
            'expires_at.after' => 'Expiry date must be in the future',
            'rooms.min' => 'Number of rooms cannot be negative',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'type' => 'license type',
            'license_number' => 'license number',
            'issued_at' => 'issue date',
            'expires_at' => 'expiry date',
            'rooms' => 'number of rooms',
        ];
    }
}
