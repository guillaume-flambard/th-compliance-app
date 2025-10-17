<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'nationality',
        'is_thai_national',
        'position_level',
        'hired_at',
        'work_permit_expires_at',
        'monthly_salary',
        'social_security_enrolled',
        'metadata',
    ];

    protected $casts = [
        'is_thai_national' => 'boolean',
        'hired_at' => 'date',
        'work_permit_expires_at' => 'date',
        'monthly_salary' => 'decimal:2',
        'social_security_enrolled' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Boot method
     */
    protected static function booted(): void
    {
        // Update company employee counts when employee is created/updated/deleted
        static::created(function (Employee $employee) {
            $employee->updateCompanyCounts();
        });

        static::updated(function (Employee $employee) {
            $employee->updateCompanyCounts();
        });

        static::deleted(function (Employee $employee) {
            $employee->updateCompanyCounts();
        });
    }

    /**
     * Relationships
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /**
     * Business Logic
     */

    /**
     * Update parent company employee counts
     */
    public function updateCompanyCounts(): void
    {
        if (!$this->company) {
            return;
        }

        $this->company->update([
            'thai_employees' => $this->company->employees()->where('is_thai_national', true)->count(),
            'foreign_employees' => $this->company->employees()->where('is_thai_national', false)->count(),
        ]);

        // Update ratio compliance
        $this->company->update([
            'ratio_compliant' => $this->company->checkRatioCompliance(),
        ]);
    }

    /**
     * Check if employee has valid work permit
     */
    public function hasValidWorkPermit(): bool
    {
        if ($this->is_thai_national) {
            return true; // Thai nationals don't need work permits
        }

        if (is_null($this->work_permit_expires_at)) {
            return false;
        }

        return $this->work_permit_expires_at->isFuture();
    }

    /**
     * Get days until work permit expiry
     */
    public function getDaysUntilWorkPermitExpiry(): ?int
    {
        if ($this->is_thai_national || is_null($this->work_permit_expires_at)) {
            return null;
        }

        return now()->diffInDays($this->work_permit_expires_at, false);
    }

    /**
     * Check if work permit is expiring soon
     */
    public function isWorkPermitExpiringSoon(int $days = 90): bool
    {
        $daysUntil = $this->getDaysUntilWorkPermitExpiry();

        if (is_null($daysUntil)) {
            return false;
        }

        return $daysUntil <= $days && $daysUntil > 0;
    }

    /**
     * Validate salary against Thai minimum wage
     */
    public function validateMinimumWage(): array
    {
        // Thai minimum wage varies by province (330-400 THB/day)
        // Using Bangkok rate: 363 THB/day = 10,890 THB/month
        $minimumWage = ($this->metadata['province'] ?? null) === 'phuket' ? 11100 : 10890;

        // Foreign employees have higher minimum requirements
        if (!$this->is_thai_national) {
            $minimumWage = match ($this->position_level) {
                'director' => 80000,
                'manager' => 50000,
                'staff' => 35000,
                default => 35000,
            };
        }

        $compliant = $this->monthly_salary >= $minimumWage;

        return [
            'compliant' => $compliant,
            'minimum_required' => $minimumWage,
            'current_salary' => (float) $this->monthly_salary,
            'shortfall' => $compliant ? 0 : $minimumWage - $this->monthly_salary,
        ];
    }

    /**
     * Check if employee is enrolled in social security
     */
    public function requiresSocialSecurity(): bool
    {
        // All employees in Thailand require social security enrollment
        return true;
    }

    /**
     * Calculate social security contribution
     */
    public function getSocialSecurityContribution(): array
    {
        // Social Security: 5% of salary, max 750 THB/month per person
        $contribution = min($this->monthly_salary * 0.05, 750);

        return [
            'employee_contribution' => $contribution,
            'employer_contribution' => $contribution,
            'total_monthly' => $contribution * 2,
        ];
    }

    /**
     * Get employee status summary
     */
    public function getStatusSummary(): array
    {
        $issues = [];

        // Check work permit
        if (!$this->is_thai_national && !$this->hasValidWorkPermit()) {
            $issues[] = [
                'type' => 'work_permit',
                'severity' => 'critical',
                'message' => 'No valid work permit',
            ];
        } elseif ($this->isWorkPermitExpiringSoon()) {
            $days = $this->getDaysUntilWorkPermitExpiry();
            $issues[] = [
                'type' => 'work_permit',
                'severity' => $days <= 30 ? 'high' : 'medium',
                'message' => "Work permit expires in {$days} days",
            ];
        }

        // Check social security
        if (!$this->social_security_enrolled) {
            $issues[] = [
                'type' => 'social_security',
                'severity' => 'high',
                'message' => 'Not enrolled in social security',
            ];
        }

        // Check minimum wage
        $wageCheck = $this->validateMinimumWage();
        if (!$wageCheck['compliant']) {
            $issues[] = [
                'type' => 'salary',
                'severity' => 'medium',
                'message' => "Salary below minimum requirement (shortfall: " . number_format($wageCheck['shortfall'], 2) . " THB)",
            ];
        }

        return [
            'is_compliant' => empty($issues),
            'issues' => $issues,
            'work_permit_status' => $this->is_thai_national ? 'not_required' : ($this->hasValidWorkPermit() ? 'valid' : 'invalid'),
        ];
    }

    /**
     * Scopes
     */
    public function scopeThai($query)
    {
        return $query->where('is_thai_national', true);
    }

    public function scopeForeign($query)
    {
        return $query->where('is_thai_national', false);
    }

    public function scopeWorkPermitExpiring($query, int $days = 90)
    {
        return $query->where('is_thai_national', false)
            ->whereNotNull('work_permit_expires_at')
            ->where('work_permit_expires_at', '<=', now()->addDays($days))
            ->where('work_permit_expires_at', '>', now());
    }

    public function scopeWithoutSocialSecurity($query)
    {
        return $query->where('social_security_enrolled', false);
    }

    /**
     * Accessors
     */
    public function getIsCompliantAttribute(): bool
    {
        $status = $this->getStatusSummary();
        return $status['is_compliant'];
    }

    public function getWorkPermitStatusAttribute(): string
    {
        if ($this->is_thai_national) {
            return 'not_required';
        }

        if (!$this->hasValidWorkPermit()) {
            return 'invalid';
        }

        if ($this->isWorkPermitExpiringSoon(30)) {
            return 'expiring_soon';
        }

        return 'valid';
    }
}
