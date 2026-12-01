<?php

namespace App\Models;

use App\Models\Concerns\UsesUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class LessonQuestion extends Model
{
    use UsesUlids;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['artifact' => 'array', 'answer' => 'array', 'is_required' => 'boolean', 'version' => 'integer'];
    }

    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function options(): HasMany { return $this->hasMany(QuestionOption::class)->orderBy('position'); }
    public function criteria(): HasMany { return $this->hasMany(QuestionRubricCriterion::class)->orderBy('position'); }
}
