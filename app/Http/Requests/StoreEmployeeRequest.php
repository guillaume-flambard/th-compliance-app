<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'nationality' => ['required', 'string', 'max:255'],
            'is_thai_national' => ['required', 'boolean'],
            'position_level' => [
                'required',
                Rule::in(['entry', 'mid', 'senior', 'manager', 'executive']),
            ],
            'hired_at' => ['nullable', 'date'],
            'work_permit_expires_at' => ['nullable', 'date', 'after:today'],
            'monthly_salary' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'social_security_enrolled' => ['required', 'boolean'],
            'metadata' => ['nullable', 'array'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Employee name is required',
            'nationality.required' => 'Nationality is required',
            'is_thai_national.required' => 'Please specify if employee is Thai national',
            'position_level.required' => 'Position level is required',
            'position_level.in' => 'Invalid position level selected',
            'monthly_salary.required' => 'Monthly salary is required',
            'monthly_salary.min' => 'Salary cannot be negative',
            'work_permit_expires_at.after' => 'Work permit expiry must be in the future',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'employee name',
            'nationality' => 'nationality',
            'is_thai_national' => 'Thai national status',
            'position_level' => 'position level',
            'hired_at' => 'hire date',
            'work_permit_expires_at' => 'work permit expiry date',
            'monthly_salary' => 'monthly salary',
            'social_security_enrolled' => 'social security enrollment',
        ];
    }
}
