<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyResponse extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'survey_responses';

    protected $fillable = [
        'survey_id',
        'submission_hash',
        'answers_json',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'answers_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(SurveyForm::class, 'survey_id');
    }
}
