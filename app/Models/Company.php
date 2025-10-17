<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'tax_id',
        'registration_number',
        'registered_capital',
        'thai_shareholders',
        'foreign_shareholders',
        'thai_employees',
        'foreign_employees',
        'structure_type',
        'ratio_compliant',
        'metadata',
    ];

    protected $casts = [
        'registered_capital' => 'decimal:2',
        'ratio_compliant' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function thaiEmployees(): HasMany
    {
        return $this->employees()->where('is_thai_national', true);
    }

    public function foreignEmployees(): HasMany
    {
        return $this->employees()->where('is_thai_national', false);
    }

    public function taxFilings(): HasMany
    {
        return $this->hasMany(TaxFiling::class);
    }

    public function deadlines(): HasMany
    {
        return $this->hasMany(Deadline::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Business Logic - Compliance Calculations
     */

    /**
     * Check if company meets 4:1 Thai:Foreign employee ratio
     */
    public function checkRatioCompliance(): bool
    {
        if ($this->foreign_employees === 0) {
            return true;
        }

        // Special case: Married to Thai national (2:1 ratio)
        if ($this->metadata['married_to_thai'] ?? false) {
            return $this->thai_employees >= ($this->foreign_employees * 2);
        }

        // Standard 4:1 ratio
        return $this->thai_employees >= ($this->foreign_employees * 4);
    }

    /**
     * Get required number of Thai employees based on foreign count
     */
    public function getRequiredThaiEmployees(): int
    {
        if ($this->foreign_employees === 0) {
            return 0;
        }

        $ratio = ($this->metadata['married_to_thai'] ?? false) ? 2 : 4;
        return $this->foreign_employees * $ratio;
    }

    /**
     * Get required registered capital (2M THB per foreigner)
     */
    public function getRequiredCapital(): float
    {
        return $this->foreign_employees * 2_000_000;
    }

    /**
     * Check if registered capital meets requirements
     */
    public function meetsCapitalRequirement(): bool
    {
        return $this->registered_capital >= $this->getRequiredCapital();
    }

    /**
     * Get overall compliance status
     */
    public function getComplianceStatus(): array
    {
        $ratioCompliant = $this->checkRatioCompliance();
        $capitalCompliant = $this->meetsCapitalRequirement();

        // Check active licenses
        $hotelLicenseValid = $this->licenses()
            ->whereIn('type', ['hotel_type_1', 'hotel_type_2', 'hotel_type_3', 'hotel_type_4', 'non_hotel_accommodation'])
            ->where('status', 'valid')
            ->exists();

        // Check work permits
        $workPermitsValid = $this->foreignEmployees()
            ->where(function ($query) {
                $query->whereNull('work_permit_expires_at')
                    ->orWhere('work_permit_expires_at', '>=', now());
            })
            ->count() === $this->foreign_employees;

        // Calculate risk score (0-100, lower is better)
        $riskScore = 0;
        if (!$ratioCompliant) $riskScore += 35;
        if (!$capitalCompliant) $riskScore += 25;
        if (!$hotelLicenseValid) $riskScore += 20;
        if (!$workPermitsValid) $riskScore += 20;

        return [
            'ratio_compliant' => $ratioCompliant,
            'capital_compliant' => $capitalCompliant,
            'hotel_license_valid' => $hotelLicenseValid,
            'work_permits_valid' => $workPermitsValid,
            'risk_score' => $riskScore,
            'status' => $riskScore === 0 ? 'compliant' : ($riskScore < 50 ? 'needs_attention' : 'critical'),
        ];
    }

    /**
     * Get compliance recommendations
     */
    public function getRecommendations(): array
    {
        $recommendations = [];

        if (!$this->checkRatioCompliance()) {
            $shortfall = $this->getRequiredThaiEmployees() - $this->thai_employees;
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'employees',
                'message' => "Hire {$shortfall} more Thai employee(s) to meet 4:1 ratio requirement",
            ];
        }

        if (!$this->meetsCapitalRequirement()) {
            $shortfall = $this->getRequiredCapital() - $this->registered_capital;
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'capital',
                'message' => "Increase registered capital by " . number_format($shortfall, 2) . " THB",
            ];
        }

        // Check expiring licenses
        $expiringLicenses = $this->licenses()
            ->where('expires_at', '<=', now()->addDays(90))
            ->where('status', '!=', 'expired')
            ->get();

        foreach ($expiringLicenses as $license) {
            $daysLeft = now()->diffInDays($license->expires_at, false);
            $recommendations[] = [
                'priority' => $daysLeft < 30 ? 'critical' : 'medium',
                'category' => 'licenses',
                'message' => "{$license->type} expires in {$daysLeft} days - start renewal process",
                'license_id' => $license->id,
            ];
        }

        return $recommendations;
    }

    /**
     * Scopes
     */
    public function scopeCompliant($query)
    {
        return $query->where('ratio_compliant', true);
    }

    public function scopeNonCompliant($query)
    {
        return $query->where('ratio_compliant', false);
    }
}
