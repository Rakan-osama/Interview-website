<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\McqAttempt;
use App\Models\Track;
use App\Support\PracticeIdeas;
use App\Support\PracticePresentation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class LessonPractice
{
    public static function cards(Track $track, Lesson $lesson, Collection $variants): Collection
    {
        $cards = $variants->map(fn ($v) => PracticePresentation::card($track,$lesson,$v));
        $prompt = $lesson->article['interview_question'] ?? '';
        $ideas = app(PracticeIdeas::class);
        $archivedLesson = $ideas->archived($lesson);
        if (!$archivedLesson && $track->slug !== FintechCurriculum::SLUG && filled($prompt)) {
            $exercise = PracticePresentation::card($track, $lesson, null);
            if (!$cards->contains(fn ($c) =>
                Str::lower(trim($c['variant']->prompt)) === Str::lower(trim($prompt))
                || Str::lower(trim($c['prompt'])) === Str::lower(trim($exercise['prompt']))
            )) {
                $cards->push($exercise);
            }
        }

        return $cards;
    }

    public static function completeIfAnswered(Track $track, Lesson $lesson, int $owner): bool
    {
        $variants = $lesson->variants()->forRoutinePractice($lesson)->with('question')->get();
        $cards = self::cards($track, $lesson, $variants);
        if ($cards->isEmpty()) {
            return false;
        }

        $attempts = McqAttempt::where('user_id', $owner)->whereIn('question_variant_id', $variants->modelKeys())
            ->distinct()->pluck('question_variant_id')->flip();
        $submitted = DB::table('question_variant_drafts')->where('user_id', $owner)
            ->whereIn('question_variant_id', $variants->modelKeys())->whereNotNull('submitted_answer')
            ->pluck('question_variant_id')->flip();

        foreach ($cards as $card) {
            if (!$card['variant']) {
                if (!$lesson->drafts()->where('user_id', $owner)->whereNotNull('submitted_answer')->exists()) {
                    return false;
                }
            } elseif (!($card['type'] === 'MCQ' ? $attempts : $submitted)->has($card['id'])) {
                return false;
            }
        }

        self::complete($lesson, $owner);

        return true;
    }

    public static function complete(Lesson $lesson, int $owner): void
    {
        $key = ['user_id' => $owner, 'lesson_id' => $lesson->id];
        DB::transaction(function () use ($key) {
            DB::table('lesson_progress')->upsert(
                [$key + ['created_at' => now()]], ['user_id', 'lesson_id'], ['user_id']
            );
            DB::table('lesson_progress')->where($key)->whereNull('completed_at')
                ->update(['completed_at' => now(), 'updated_at' => now()]);
        });
    }
}
