<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees for a company.
     */
    public function index(Request $request, Company $company): Response
    {
        $this->authorize('view', $company);

        $employees = $company->employees()
            ->latest()
            ->get()
            ->map(fn($employee) => [
                'id' => $employee->id,
                'name' => $employee->name,
                'nationality' => $employee->nationality,
                'is_thai_national' => $employee->is_thai_national,
                'position_level' => $employee->position_level,
                'hired_at' => $employee->hired_at?->toDateString(),
                'work_permit_expires_at' => $employee->work_permit_expires_at?->toDateString(),
                'monthly_salary' => (float) $employee->monthly_salary,
                'social_security_enrolled' => $employee->social_security_enrolled,
                'work_permit_status' => $employee->work_permit_status,
            ]);

        return Inertia::render('employees/index', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'employees' => $employees,
        ]);
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(Request $request, Company $company): Response
    {
        $this->authorize('view', $company);

        return Inertia::render('employees/create', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
        ]);
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(StoreEmployeeRequest $request, Company $company)
    {
        $this->authorize('update', $company);

        $employee = $company->employees()->create($request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Employee added successfully.');
    }

    /**
     * Display the specified employee.
     */
    public function show(Request $request, Company $company, Employee $employee): Response
    {
        $this->authorize('view', $company);

        if ($employee->company_id !== $company->id) {
            abort(404);
        }

        return Inertia::render('employees/show', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'nationality' => $employee->nationality,
                'is_thai_national' => $employee->is_thai_national,
                'position_level' => $employee->position_level,
                'hired_at' => $employee->hired_at?->toDateString(),
                'work_permit_expires_at' => $employee->work_permit_expires_at?->toDateString(),
                'monthly_salary' => (float) $employee->monthly_salary,
                'social_security_enrolled' => $employee->social_security_enrolled,
                'work_permit_status' => $employee->work_permit_status,
                'minimum_wage_compliant' => $employee->meetsMinimumWage(),
                'metadata' => $employee->metadata,
            ],
        ]);
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Request $request, Company $company, Employee $employee): Response
    {
        $this->authorize('update', $company);

        if ($employee->company_id !== $company->id) {
            abort(404);
        }

        return Inertia::render('employees/edit', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'nationality' => $employee->nationality,
                'is_thai_national' => $employee->is_thai_national,
                'position_level' => $employee->position_level,
                'hired_at' => $employee->hired_at?->toDateString(),
                'work_permit_expires_at' => $employee->work_permit_expires_at?->toDateString(),
                'monthly_salary' => (float) $employee->monthly_salary,
                'social_security_enrolled' => $employee->social_security_enrolled,
                'metadata' => $employee->metadata,
            ],
        ]);
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(UpdateEmployeeRequest $request, Company $company, Employee $employee)
    {
        $this->authorize('update', $company);

        if ($employee->company_id !== $company->id) {
            abort(404);
        }

        $employee->update($request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy(Request $request, Company $company, Employee $employee)
    {
        $this->authorize('update', $company);

        if ($employee->company_id !== $company->id) {
            abort(404);
        }

        $employee->delete();

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'Employee deleted successfully.');
    }
}
