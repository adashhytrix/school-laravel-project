<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamPaper extends Model
{
    protected $fillable = [
        'exam_id',
        'duration_minutes',
        'title',
        'instructions',
        'questions',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'questions' => 'array',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function getQuestionTotalAttribute(): float
    {
        return collect($this->questions)->sum(fn (array $question) => (float) $question['marks']);
    }
}
