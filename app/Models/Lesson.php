<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Lesson extends Model
{
    protected $casts = ['article' => 'array'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(LessonGroup::class, 'lesson_group_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function variants(): HasManyThrough
    {
        return $this->hasManyThrough(QuestionVariant::class, Question::class);
    }

    public function drafts(): HasMany
    {
        return $this->hasMany(DraftAnswer::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }
}
