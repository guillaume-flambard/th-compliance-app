<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization handled in controller via CompanyPolicy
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
            'title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'type' => [
                'sometimes',
                'required',
                Rule::in([
                    // Legal & Registration
                    'company_registration',
                    'tax_registration',
                    'vat_certificate',
                    'social_security_registration',

                    // Licenses & Permits
                    'hotel_license',
                    'work_permit',
                    'food_license',
                    'liquor_license',
                    'entertainment_license',
                    'building_permit',

                    // Compliance Documents
                    'annual_report',
                    'audit_report',
                    'tax_return',
                    'financial_statement',

                    // Employee Documents
                    'employment_contract',
                    'passport',
                    'visa',
                    'work_permit_application',

                    // Regulations & Reference
                    'regulation',
                    'law',
                    'guideline',

                    // Other
                    'contract',
                    'invoice',
                    'receipt',
                    'letter',
                    'other',
                ]),
            ],
            'file' => [
                'nullable', // File is optional for updates (can update metadata only)
                'file',
                'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
                'max:10240', // 10MB max
            ],
            'metadata' => [
                'nullable',
                'array',
            ],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'type' => 'document type',
            'file' => 'document file',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.mimes' => 'The file must be a PDF, image, or Office document (PDF, JPG, PNG, DOC, XLS).',
            'file.max' => 'The file size must not exceed 10MB.',
            'type.required' => 'Please select a document type.',
            'type.in' => 'The selected document type is invalid.',
        ];
    }
}
