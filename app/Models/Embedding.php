<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Embedding extends Model
{
    use HasFactory;

    protected $fillable = [
        'embeddable_type',
        'embeddable_id',
        'content',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * Relationships
     */
    public function embeddable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Note: Vector column will be added after PostgreSQL with pgvector is set up
     * For now, embeddings can be stored as JSON in metadata
     */
}
