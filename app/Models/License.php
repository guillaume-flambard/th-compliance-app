<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class License extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'type',
        'license_number',
        'issued_at',
        'expires_at',
        'status',
        'rooms',
        'document_path',
        'metadata',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'expires_at' => 'date',
        'metadata' => 'array',
    ];

    /**
     * Boot method to auto-update status
     */
    protected static function booted(): void
    {
        static::saving(function (License $license) {
            $license->updateStatus();
        });
    }

    /**
     * Relationships
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function deadlines(): MorphMany
    {
        return $this->morphMany(Deadline::class, 'deadlineable');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function primaryDocument(): MorphOne
    {
        return $this->morphOne(Document::class, 'documentable')->latest();
    }

    /**
     * Business Logic
     */

    /**
     * Update license status based on expiry date
     */
    public function updateStatus(): void
    {
        $daysUntilExpiry = now()->diffInDays($this->expires_at, false);

        if ($daysUntilExpiry < 0) {
            $this->status = 'expired';
        } elseif ($daysUntilExpiry <= 90) {
            $this->status = 'expiring_soon';
        } else {
            $this->status = 'valid';
        }
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiry(): int
    {
        return now()->diffInDays($this->expires_at, false);
    }

    /**
     * Check if license is expiring soon (within 90 days)
     */
    public function isExpiringSoon(int $days = 90): bool
    {
        return $this->getDaysUntilExpiry() <= $days && $this->getDaysUntilExpiry() > 0;
    }

    /**
     * Check if license is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Get human-readable license type
     */
    public function getTypeName(): string
    {
        return match ($this->type) {
            'hotel_type_1' => 'Hotel License Type 1 (Up to 50 rooms)',
            'hotel_type_2' => 'Hotel License Type 2 (>50 rooms or with restaurant)',
            'hotel_type_3' => 'Hotel License Type 3 (Extended services)',
            'hotel_type_4' => 'Hotel License Type 4 (Full service hotel)',
            'non_hotel_accommodation' => 'Non-Hotel Accommodation (≤8 rooms, ≤30 guests)',
            'work_permit' => 'Work Permit',
            'food_license' => 'Food Service License',
            'liquor_license' => 'Liquor License',
            'entertainment_license' => 'Entertainment License',
            'building_permit' => 'Building Permit',
            default => ucwords(str_replace('_', ' ', $this->type)),
        };
    }

    /**
     * Validate if hotel type is appropriate for room count
     */
    public function validateHotelType(): array
    {
        if (!in_array($this->type, ['hotel_type_1', 'hotel_type_2', 'hotel_type_3', 'hotel_type_4', 'non_hotel_accommodation'])) {
            return ['valid' => true, 'message' => null];
        }

        if (is_null($this->rooms)) {
            return ['valid' => false, 'message' => 'Room count is required for hotel licenses'];
        }

        // Non-hotel accommodation rules (2023 reform)
        if ($this->type === 'non_hotel_accommodation') {
            if ($this->rooms > 8) {
                return [
                    'valid' => false,
                    'message' => 'Non-hotel accommodation limited to 8 rooms. You need a Hotel License.',
                ];
            }
            if (($this->metadata['max_guests'] ?? 0) > 30) {
                return [
                    'valid' => false,
                    'message' => 'Non-hotel accommodation limited to 30 guests. You need a Hotel License.',
                ];
            }
        }

        // Hotel Type 1 validation
        if ($this->type === 'hotel_type_1' && $this->rooms > 50) {
            return [
                'valid' => false,
                'message' => 'Hotel Type 1 limited to 50 rooms. Consider Type 2 or higher.',
            ];
        }

        // Type 2 minimum requirement
        if ($this->type === 'hotel_type_2' && $this->rooms <= 50 && !($this->metadata['has_restaurant'] ?? false)) {
            return [
                'valid' => false,
                'message' => 'Type 2 requires >50 rooms OR restaurant service.',
            ];
        }

        return ['valid' => true, 'message' => null];
    }

    /**
     * Get renewal deadline date (usually 30 days before expiry)
     */
    public function getRenewalDeadline(): Carbon
    {
        return $this->expires_at->copy()->subDays(30);
    }

    /**
     * Calculate annual license fee
     */
    public function getAnnualFee(): ?float
    {
        if (!in_array($this->type, ['hotel_type_1', 'hotel_type_2', 'hotel_type_3', 'hotel_type_4'])) {
            return null;
        }

        // 80 THB per room annually (as per Thai hotel regulations)
        return $this->rooms * 80;
    }

    /**
     * Get priority level for renewal
     */
    public function getRenewalPriority(): string
    {
        $days = $this->getDaysUntilExpiry();

        if ($days < 0) return 'expired';
        if ($days <= 30) return 'critical';
        if ($days <= 60) return 'high';
        if ($days <= 90) return 'medium';
        return 'low';
    }

    /**
     * Scopes
     */
    public function scopeValid($query)
    {
        return $query->where('status', 'valid');
    }

    public function scopeExpiring($query, int $days = 90)
    {
        return $query->where('expires_at', '<=', now()->addDays($days))
            ->where('expires_at', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeHotelLicenses($query)
    {
        return $query->whereIn('type', [
            'hotel_type_1',
            'hotel_type_2',
            'hotel_type_3',
            'hotel_type_4',
            'non_hotel_accommodation',
        ]);
    }

    public function scopeWorkPermits($query)
    {
        return $query->where('type', 'work_permit');
    }

    /**
     * Accessors
     */
    public function getIsValidAttribute(): bool
    {
        return $this->status === 'valid';
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === 'expired';
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->status === 'expiring_soon';
    }
}
