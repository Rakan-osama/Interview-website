<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class LessonGroup extends Model
{
    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function questions(): HasManyThrough
    {
        return $this->hasManyThrough(Question::class, Lesson::class)->whereNull('lessons.retired_at');
    }
}
