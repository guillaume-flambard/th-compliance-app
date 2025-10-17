<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Deadline extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'deadlineable_type',
        'deadlineable_id',
        'type',
        'deadline_date',
        'reminder_sent',
        'reminder_sent_at',
        'completed',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'deadline_date' => 'date',
        'reminder_sent' => 'boolean',
        'reminder_sent_at' => 'datetime',
        'completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function deadlineable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Business Logic
     */

    /**
     * Get days until deadline
     */
    public function getDaysUntilDeadline(): int
    {
        return now()->diffInDays($this->deadline_date, false);
    }

    /**
     * Check if deadline is overdue
     */
    public function isOverdue(): bool
    {
        return !$this->completed && $this->deadline_date->isPast();
    }

    /**
     * Get priority level
     */
    public function getPriority(): string
    {
        if ($this->completed) {
            return 'completed';
        }

        $days = $this->getDaysUntilDeadline();

        if ($days < 0) return 'overdue';
        if ($days <= 7) return 'critical';
        if ($days <= 30) return 'high';
        if ($days <= 60) return 'medium';
        return 'low';
    }

    /**
     * Mark as completed
     */
    public function markAsCompleted(string $notes = null): void
    {
        $this->update([
            'completed' => true,
            'completed_at' => now(),
            'notes' => $notes ?? $this->notes,
        ]);
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('completed', false);
    }

    public function scopeCompleted($query)
    {
        return $query->where('completed', true);
    }

    public function scopeOverdue($query)
    {
        return $query->where('completed', false)
            ->where('deadline_date', '<', now());
    }

    public function scopeUpcoming($query, int $days = 30)
    {
        return $query->where('completed', false)
            ->where('deadline_date', '<=', now()->addDays($days))
            ->where('deadline_date', '>=', now());
    }
}
