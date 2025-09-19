<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'title',
        'purpose',
        'purpose_description',
        'document_type',
        'page_count',
        'sk_date',
        'submission_type',
        'document_file_path',
        'document_link',
        'status',
        'claimed_by_id',
        'feedback_notes',
        'feedback_file_path',
        'needs_stamp',
        'director_signature_path',
        'legal_signature_path',
        'qr_code_path',
        'signature_meta',
        'approved_at',
        'rejected_at',
        'returned_to_unit_at',
        'completed_at',
    ];

    protected $casts = [
        'sk_date' => 'date',
        'page_count' => 'integer',
        'signature_meta' => 'array',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'returned_to_unit_at' => 'datetime',
        'completed_at' => 'datetime',
        'needs_stamp' => 'boolean',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unit_id');
    }

    public function claimedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'claimed_by_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DocumentLog::class);
    }

    public function statusLabel(): Attribute
    {
        return Attribute::get(function (): string {
            return DocumentStatus::labels()[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
        });
    }

    public function isInternal(): bool
    {
        return $this->document_type === 'internal';
    }

    public function needsDirectorSignaturePad(): bool
    {
        return $this->page_count <= 20;
    }

    public function requiresQrCode(): bool
    {
        return $this->isInternal() && $this->page_count > 20;
    }

    public function requiresLegalSignature(): bool
    {
        return $this->document_type === 'eksternal' && $this->page_count > 20;
    }
}
