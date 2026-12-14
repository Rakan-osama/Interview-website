<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionVariant extends Model
{
    protected $casts = ['details' => 'array'];

    #[Scope]
    protected function forRoutinePractice(Builder $query): void
    {
        $query->availableForPractice()->whereNull('question_variants.duplicate_of_variant_id');
    }

    #[Scope]
    protected function availableForPractice(Builder $query): void
    {
        $query->where(fn (Builder $variants) => $variants->whereNull('question_variants.source_key')
            ->orWhereNotIn('question_variants.source_key', config('question-practice.withdrawn_variants')));
    }

    public function isWithdrawn(): bool
    {
        return in_array($this->source_key, config('question-practice.withdrawn_variants'), true);
    }

    public function displayTitle(): string
    {
        return $this->details['title'] ?? $this->question->title;
    }

    public function artifact(): array
    {
        $artifact = $this->details['artifact'] ?? null;
        if (is_string($artifact)) {
            $decoded = json_decode($artifact, true);
            $artifact = is_array($decoded) ? $decoded : ['content' => $artifact];
        }

        return is_array($artifact) ? array_filter($artifact, 'is_string') : [];
    }

    public function referenceAnswer(): array
    {
        $answer = json_decode($this->answer, true);
        if (!is_array($answer)) {
            return ['direct' => $this->answer];
        }

        $parts = array_intersect_key($answer, array_flip(['direct', 'reasoning', 'detailed', 'code', 'commonMistake', 'followUp', 'guidance']));

        return array_filter($parts, fn ($part) => is_string($part) && trim($part) !== '');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(McqAttempt::class);
    }

    public function alternateChoiceFeedback(): Collection
    {
        $root = $this->duplicate_of_variant_id ?? $this->id;

        return self::query()
            ->where(fn (Builder $query) => $query->whereKey($root)->orWhere('duplicate_of_variant_id', $root))
            ->whereKeyNot($this->id)
            ->orderBy('id')
            ->get()
            ->reject(fn (self $variant) => $variant->answer === $this->answer)
            ->uniqueStrict('answer');
    }
}
