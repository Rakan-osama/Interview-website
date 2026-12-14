<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    public const LEVELS = ['Junior', 'Mid-Level', 'Senior'];

    protected $casts = ['reading_plan' => 'array'];

    public function tracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class)->orderBy('tracks.title');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->orderBy('skills.name');
    }

    public function readingProgress(): HasMany
    {
        return $this->hasMany(ReadingProgress::class);
    }

    public function chapters(): array
    {
        return $this->reading_plan['chapters'] ?? [];
    }
}
