<?php

namespace App\Models;

use App\Support\PracticeIdeas;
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
    protected function forRoutinePractice(Builder $query, ?Lesson $lesson = null, bool $joinedQuestion = false): void
    {
        $query->availableForPractice($lesson, $joinedQuestion)->whereNull('question_variants.duplicate_of_variant_id');
    }

    #[Scope]
    protected function availableForPractice(Builder $query, ?Lesson $lesson = null, bool $joinedQuestion = false): void
    {
        $query->whereNull('question_variants.withdrawal_reason')
            ->where(fn (Builder $q) => $q->whereNull('question_variants.source_key')
                ->when($joinedQuestion,
                    fn ($q) => $q->orWhereIn('q.type', ['single_choice','multiple_choice']),
                    fn ($q) => $q->orWhereHas('question', fn ($question) => $question->whereIn('type', ['single_choice','multiple_choice'])))
                ->orWhereNotIn('question_variants.source_key', app(PracticeIdeas::class)->archivedVariants($lesson)));
    }

    public function isWithdrawn(): bool
    {
        return $this->withdrawal_reason !== null;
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

    public function duplicates(): HasMany
    {
        return $this->hasMany(self::class, 'duplicate_of_variant_id')->orderBy('id');
    }

    public function alternateFeedback(): Collection
    {
        $root = $this->duplicate_of_variant_id ?? $this->id;

        $related = $root === $this->id && $this->relationLoaded('duplicates')
            ? new Collection($this->duplicates->all())
            : self::query()
            ->where(fn (Builder $query) => $query->whereKey($root)->orWhere('duplicate_of_variant_id', $root))
            ->whereKeyNot($this->id)
            ->orderBy('id')
            ->get();
        $canonical = $root === $this->id ? $this : $related->find($root);
        foreach ($canonical?->details['alternate_answers'] ?? [] as $answer) {
            $alternate = new self();
            $alternate->answer = $answer;
            $related->push($alternate);
        }

        return $related
            ->reject(fn (self $variant) => $variant->answer === $this->answer)
            ->uniqueStrict('answer');
    }
}
