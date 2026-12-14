<?php

namespace App\Services;

use App\Enums\QuestionType;
use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class CurriculumReview
{
    public function missedChoices(User $owner): Paginator
    {
        $ranked = DB::table('mcq_attempts as attempts')
            ->join('question_variants', 'question_variants.id', '=', 'attempts.question_variant_id')
            ->join('questions', 'questions.id', '=', 'question_variants.question_id')
            ->join('lessons', 'lessons.id', '=', 'questions.lesson_id')
            ->join('lesson_groups', 'lesson_groups.id', '=', 'lessons.lesson_group_id')
            ->join('tracks', 'tracks.id', '=', 'lesson_groups.track_id')
            ->where('attempts.user_id', $owner->id)
            ->whereNull('lessons.retired_at')->whereNull('question_variants.withdrawal_reason')
            ->whereIn('questions.type', [QuestionType::SingleChoice->value, QuestionType::MultipleChoice->value])
            ->select([
                'attempts.id as attempt_id', 'attempts.answered_at', 'attempts.is_correct', 'attempts.question_variant_id',
                'questions.title', 'lessons.title as lesson_title', 'lessons.slug as lesson_slug', 'tracks.slug as track_slug',
            ])
            ->selectRaw('ROW_NUMBER() OVER (PARTITION BY attempts.question_variant_id ORDER BY attempts.answered_at DESC, attempts.id DESC) AS attempt_rank')
            ->selectRaw('SUM(CASE WHEN attempts.is_correct = 0 THEN 1 ELSE 0 END) OVER (PARTITION BY attempts.question_variant_id) AS misses');

        return DB::query()->fromSub($ranked, 'ranked')
            ->where('attempt_rank', 1)->where('is_correct', false)
            ->orderByDesc('misses')->orderByDesc('answered_at')->orderByDesc('attempt_id')
            ->simplePaginate(8, ['*'], 'review_page')->withQueryString();
    }

    public function bookmarks(User $owner): Paginator
    {
        return DB::table('lesson_review_bookmarks as bookmarks')
            ->join('lessons', 'lessons.id', '=', 'bookmarks.lesson_id')
            ->join('lesson_groups', 'lesson_groups.id', '=', 'lessons.lesson_group_id')
            ->join('tracks', 'tracks.id', '=', 'lesson_groups.track_id')
            ->where('bookmarks.user_id', $owner->id)->whereNull('lessons.retired_at')
            ->orderByDesc('bookmarks.created_at')->orderByDesc('bookmarks.lesson_id')
            ->simplePaginate(8, ['lessons.title', 'lessons.slug', 'tracks.slug as track_slug'], 'bookmark_page')->withQueryString();
    }
}
