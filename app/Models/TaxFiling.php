<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TaxFiling extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'type',
        'filing_period',
        'due_date',
        'filed_at',
        'status',
        'amount',
        'reference_number',
        'document_path',
        'metadata',
    ];

    protected $casts = [
        'due_date' => 'date',
        'filed_at' => 'date',
        'amount' => 'decimal:2',
        'metadata' => 'array',
    ];

    /**
     * Boot method
     */
    protected static function booted(): void
    {
        static::saving(function (TaxFiling $filing) {
            $filing->updateStatus();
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

    /**
     * Business Logic
     */

    /**
     * Update filing status based on dates
     */
    public function updateStatus(): void
    {
        if ($this->filed_at) {
            $this->status = $this->filed_at->isAfter($this->due_date) ? 'late' : 'filed';
        } elseif (now()->isAfter($this->due_date)) {
            $this->status = 'overdue';
        } else {
            $this->status = 'pending';
        }
    }

    /**
     * Get human-readable tax type
     */
    public function getTypeName(): string
    {
        return match ($this->type) {
            'cit' => 'Corporate Income Tax',
            'vat' => 'Value Added Tax (VAT)',
            'withholding' => 'Withholding Tax',
            'social_security' => 'Social Security Contribution',
            default => ucwords(str_replace('_', ' ', $this->type)),
        };
    }

    /**
     * Get days until due date
     */
    public function getDaysUntilDue(): int
    {
        return now()->diffInDays($this->due_date, false);
    }

    /**
     * Check if filing is overdue
     */
    public function isOverdue(): bool
    {
        return !$this->filed_at && $this->due_date->isPast();
    }

    /**
     * Calculate late penalties (simplified)
     */
    public function calculateLatePenalty(): ?float
    {
        if (!$this->isOverdue() || !$this->amount) {
            return null;
        }

        $daysLate = abs($this->getDaysUntilDue());

        // Simplified penalty: 1.5% per month
        $monthsLate = ceil($daysLate / 30);
        $penaltyRate = $monthsLate * 0.015;

        return $this->amount * $penaltyRate;
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeFiled($query)
    {
        return $query->whereIn('status', ['filed', 'late']);
    }

    public function scopeDueSoon($query, int $days = 30)
    {
        return $query->where('status', 'pending')
            ->where('due_date', '<=', now()->addDays($days))
            ->where('due_date', '>', now());
    }
}
