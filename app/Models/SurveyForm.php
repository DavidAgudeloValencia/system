<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyForm extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_EXPIRED = 'expired';

    protected $table = 'surveys';

    protected $fillable = [
        'user_id',
        'public_token',
        'title',
        'description',
        'status',
        'questions_json',
        'summary_json',
        'responses_count',
        'expires_at',
        'delete_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'questions_json' => 'array',
            'summary_json' => 'array',
            'responses_count' => 'integer',
            'expires_at' => 'datetime',
            'delete_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(SurveyResponse::class, 'survey_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isAcceptingResponses(): bool
    {
        $maxResponses = (int) config('survey.max_responses_per_survey');

        return $this->status === self::STATUS_PUBLISHED
            && ! $this->isExpired()
            && $this->responses_count < $maxResponses;
    }

    public function publicCacheKey(): string
    {
        return "survey:public:{$this->public_token}";
    }
}
