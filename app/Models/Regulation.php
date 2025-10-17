<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Regulation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'content',
        'summary',
        'effective_from',
        'effective_until',
        'source_url',
        'tags',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_until' => 'date',
        'tags' => 'array',
    ];

    /**
     * Boot method
     */
    protected static function booted(): void
    {
        static::creating(function (Regulation $regulation) {
            if (empty($regulation->slug)) {
                $regulation->slug = Str::slug($regulation->title);
            }
        });
    }

    /**
     * Relationships
     */
    public function embeddings(): MorphMany
    {
        return $this->morphMany(Embedding::class, 'embeddable');
    }

    /**
     * Business Logic
     */

    /**
     * Check if regulation is currently effective
     */
    public function isEffective(): bool
    {
        $now = now();

        if ($this->effective_from && $now->isBefore($this->effective_from)) {
            return false;
        }

        if ($this->effective_until && $now->isAfter($this->effective_until)) {
            return false;
        }

        return true;
    }

    /**
     * Get category name
     */
    public function getCategoryName(): string
    {
        return ucwords(str_replace('_', ' ', $this->category));
    }

    /**
     * Scopes
     */
    public function scopeEffective($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('effective_from')
                ->orWhere('effective_from', '<=', now());
        })->where(function ($q) {
            $q->whereNull('effective_until')
                ->orWhere('effective_until', '>=', now());
        });
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->whereRaw(
            'MATCH(title, content, summary) AGAINST(? IN BOOLEAN MODE)',
            [$search]
        );
    }
}
