<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CompanyController extends Controller
{
    /**
     * Display a listing of companies for the authenticated user.
     */
    public function index(Request $request): Response
    {
        $companies = $request->user()
            ->companies()
            ->with(['licenses', 'employees'])
            ->withCount(['licenses', 'employees'])
            ->latest()
            ->get()
            ->map(function (Company $company) {
                return [
                    'id' => $company->id,
                    'name' => $company->name,
                    'tax_id' => $company->tax_id,
                    'structure_type' => $company->structure_type,
                    'registered_capital' => (float) $company->registered_capital,
                    'thai_employees' => $company->thai_employees,
                    'foreign_employees' => $company->foreign_employees,
                    'ratio_compliant' => $company->ratio_compliant,
                    'licenses_count' => $company->licenses_count,
                    'employees_count' => $company->employees_count,
                    'compliance_status' => $company->getComplianceStatus(),
                    'created_at' => $company->created_at->toDateString(),
                ];
            });

        return Inertia::render('companies/index', [
            'companies' => $companies,
        ]);
    }

    /**
     * Show the form for creating a new company.
     */
    public function create(): Response
    {
        return Inertia::render('companies/create');
    }

    /**
     * Store a newly created company in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        $company = $request->user()->companies()->create($request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Company created successfully!');
    }

    /**
     * Display the specified company.
     */
    public function show(Request $request, Company $company): Response
    {
        // Authorize - ensure user owns this company
        $this->authorize('view', $company);

        $company->load([
            'licenses' => fn($q) => $q->latest(),
            'employees' => fn($q) => $q->latest(),
            'taxFilings' => fn($q) => $q->where('status', 'pending')->latest(),
            'deadlines' => fn($q) => $q->pending()->upcoming(90)->latest('deadline_date'),
        ]);

        return Inertia::render('companies/show', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'tax_id' => $company->tax_id,
                'registration_number' => $company->registration_number,
                'registered_capital' => (float) $company->registered_capital,
                'thai_shareholders' => $company->thai_shareholders,
                'foreign_shareholders' => $company->foreign_shareholders,
                'thai_employees' => $company->thai_employees,
                'foreign_employees' => $company->foreign_employees,
                'structure_type' => $company->structure_type,
                'ratio_compliant' => $company->ratio_compliant,
                'metadata' => $company->metadata,
                'created_at' => $company->created_at->toDateString(),
            ],
            'complianceStatus' => $company->getComplianceStatus(),
            'recommendations' => $company->getRecommendations(),
            'requiredCapital' => $company->getRequiredCapital(),
            'requiredThaiEmployees' => $company->getRequiredThaiEmployees(),
            'licenses' => $company->licenses->map(fn($license) => [
                'id' => $license->id,
                'type' => $license->type,
                'type_name' => $license->getTypeName(),
                'license_number' => $license->license_number,
                'issued_at' => $license->issued_at->toDateString(),
                'expires_at' => $license->expires_at->toDateString(),
                'days_until_expiry' => $license->getDaysUntilExpiry(),
                'status' => $license->status,
                'renewal_priority' => $license->getRenewalPriority(),
            ]),
            'employees' => $company->employees->map(fn($employee) => [
                'id' => $employee->id,
                'name' => $employee->name,
                'nationality' => $employee->nationality,
                'is_thai_national' => $employee->is_thai_national,
                'position_level' => $employee->position_level,
                'monthly_salary' => (float) $employee->monthly_salary,
                'work_permit_status' => $employee->work_permit_status,
                'social_security_enrolled' => $employee->social_security_enrolled,
            ]),
            'upcomingDeadlines' => $company->deadlines->map(fn($deadline) => [
                'id' => $deadline->id,
                'type' => $deadline->type,
                'deadline_date' => $deadline->deadline_date->toDateString(),
                'days_until' => $deadline->getDaysUntilDeadline(),
                'priority' => $deadline->getPriority(),
            ]),
        ]);
    }

    /**
     * Show the form for editing the specified company.
     */
    public function edit(Request $request, Company $company): Response
    {
        $this->authorize('update', $company);

        return Inertia::render('companies/edit', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
                'tax_id' => $company->tax_id,
                'registration_number' => $company->registration_number,
                'registered_capital' => (float) $company->registered_capital,
                'thai_shareholders' => $company->thai_shareholders,
                'foreign_shareholders' => $company->foreign_shareholders,
                'structure_type' => $company->structure_type,
                'metadata' => $company->metadata,
            ],
        ]);
    }

    /**
     * Update the specified company in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $this->authorize('update', $company);

        $company->update($request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Company updated successfully!');
    }

    /**
     * Remove the specified company from storage.
     */
    public function destroy(Request $request, Company $company)
    {
        $this->authorize('delete', $company);

        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company deleted successfully!');
    }
}
