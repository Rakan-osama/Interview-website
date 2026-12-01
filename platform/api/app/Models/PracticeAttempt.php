<?php

namespace App\Models;

use App\Models\Concerns\UsesUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class PracticeAttempt extends Model
{
    use UsesUlids;
    protected $guarded = [];
    protected function casts(): array { return ['completed_at' => 'datetime', 'question_set_version' => 'integer']; }
    public function lesson(): BelongsTo { return $this->belongsTo(Lesson::class); }
    public function responses(): HasMany { return $this->hasMany(QuestionResponse::class); }
}
