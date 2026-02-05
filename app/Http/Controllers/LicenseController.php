<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLicenseRequest;
use App\Http\Requests\UpdateLicenseRequest;
use App\Models\Company;
use App\Models\License;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LicenseController extends Controller
{
    /**
     * Display a listing of licenses for a company.
     */
    public function index(Request $request, Company $company): Response
    {
        $this->authorize('view', $company);

        $licenses = $company->licenses()
            ->latest()
            ->get()
            ->map(fn($license) => [
                'id' => $license->id,
                'type' => $license->type,
                'type_name' => $license->getTypeName(),
                'license_number' => $license->license_number,
                'issued_at' => $license->issued_at?->toDateString(),
                'expires_at' => $license->expires_at->toDateString(),
                'days_until_expiry' => $license->getDaysUntilExpiry(),
                'status' => $license->status,
                'renewal_priority' => $license->getRenewalPriority(),
                'rooms' => $license->rooms,
            ]);

        return Inertia::render('licenses/index', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'licenses' => $licenses,
        ]);
    }

    /**
     * Show the form for creating a new license.
     */
    public function create(Request $request, Company $company): Response
    {
        $this->authorize('view', $company);

        return Inertia::render('licenses/create', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
        ]);
    }

    /**
     * Store a newly created license in storage.
     */
    public function store(StoreLicenseRequest $request, Company $company)
    {
        $this->authorize('update', $company);

        $license = $company->licenses()->create($request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'License added successfully.');
    }

    /**
     * Display the specified license.
     */
    public function show(Request $request, Company $company, License $license): Response
    {
        $this->authorize('view', $company);

        if ($license->company_id !== $company->id) {
            abort(404);
        }

        return Inertia::render('licenses/show', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'license' => [
                'id' => $license->id,
                'type' => $license->type,
                'type_name' => $license->getTypeName(),
                'license_number' => $license->license_number,
                'issued_at' => $license->issued_at?->toDateString(),
                'expires_at' => $license->expires_at->toDateString(),
                'days_until_expiry' => $license->getDaysUntilExpiry(),
                'status' => $license->status,
                'renewal_priority' => $license->getRenewalPriority(),
                'rooms' => $license->rooms,
                'metadata' => $license->metadata,
                'validation' => $license->validateHotelType(),
            ],
        ]);
    }

    /**
     * Show the form for editing the specified license.
     */
    public function edit(Request $request, Company $company, License $license): Response
    {
        $this->authorize('update', $company);

        if ($license->company_id !== $company->id) {
            abort(404);
        }

        return Inertia::render('licenses/edit', [
            'company' => [
                'id' => $company->id,
                'name' => $company->name,
            ],
            'license' => [
                'id' => $license->id,
                'type' => $license->type,
                'license_number' => $license->license_number,
                'issued_at' => $license->issued_at?->toDateString(),
                'expires_at' => $license->expires_at->toDateString(),
                'rooms' => $license->rooms,
                'metadata' => $license->metadata,
            ],
        ]);
    }

    /**
     * Update the specified license in storage.
     */
    public function update(UpdateLicenseRequest $request, Company $company, License $license)
    {
        $this->authorize('update', $company);

        if ($license->company_id !== $company->id) {
            abort(404);
        }

        $license->update($request->validated());

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'License updated successfully.');
    }

    /**
     * Remove the specified license from storage.
     */
    public function destroy(Request $request, Company $company, License $license)
    {
        $this->authorize('update', $company);

        if ($license->company_id !== $company->id) {
            abort(404);
        }

        $license->delete();

        return redirect()
            ->route('companies.show', $company)
            ->with('success', 'License deleted successfully.');
    }
}
