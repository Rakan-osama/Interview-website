<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class McqAttempt extends Model
{
    protected $fillable = ['source_key', 'user_id', 'question_variant_id', 'is_correct', 'answered_at'];

    protected $casts = ['is_correct' => 'boolean', 'answered_at' => 'datetime'];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(QuestionVariant::class, 'question_variant_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function selectedOptions(): BelongsToMany
    {
        return $this->belongsToMany(QuestionOption::class);
    }
}
