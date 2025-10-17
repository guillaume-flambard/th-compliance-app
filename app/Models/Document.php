<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'documentable_type',
        'documentable_id',
        'name',
        'type',
        'path',
        'size',
        'description',
        'extracted_data',
    ];

    protected $casts = [
        'size' => 'integer',
        'extracted_data' => 'array',
    ];

    /**
     * Relationships
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Business Logic
     */

    /**
     * Get temporary URL for document (1 hour)
     */
    public function getTemporaryUrl(): string
    {
        return Storage::disk('r2')->temporaryUrl($this->path, now()->addHour());
    }

    /**
     * Get file size in human-readable format
     */
    public function getFormattedSize(): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }

    /**
     * Check if document has been OCR processed
     */
    public function hasExtractedData(): bool
    {
        return !is_null($this->extracted_data) && !empty($this->extracted_data);
    }

    /**
     * Get file extension
     */
    public function getExtension(): string
    {
        return pathinfo($this->path, PATHINFO_EXTENSION);
    }

    /**
     * Check if document is an image
     */
    public function isImage(): bool
    {
        return in_array(strtolower($this->type), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    /**
     * Check if document is a PDF
     */
    public function isPdf(): bool
    {
        return strtolower($this->type) === 'pdf';
    }
}
