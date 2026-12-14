<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\LessonGroup;
use App\Models\McqAttempt;
use App\Models\QuestionVariant;
use App\Models\Track;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GroupPracticeController extends Controller
{
    public function next(Request $request, Track $track, LessonGroup $group): RedirectResponse
    {
        $owner = $request->user()->id;
        $mode = $request->query('mode', 'all');
        abort_unless(in_array($mode, ['all', 'incorrect'], true), 404);

        $attempts = McqAttempt::query()->where('user_id', $owner)
            ->whereColumn('mcq_attempts.question_variant_id', 'question_variants.id');
        $variants = QuestionVariant::query()
            ->join('questions', 'questions.id', '=', 'question_variants.question_id')
            ->join('lessons', 'lessons.id', '=', 'questions.lesson_id')
            ->leftJoin('question_variant_views as views', function (JoinClause $join) use ($owner): void {
                $join->on('views.question_variant_id', '=', 'question_variants.id')->where('views.user_id', $owner);
            })
            ->where('lessons.lesson_group_id', $group->id)
            ->whereNull('lessons.retired_at')
            ->where('question_variants.id', '!=', $request->integer('skip'));

        if ($mode === 'incorrect') {
            $latestResult = $attempts->select('is_correct')->orderByDesc('answered_at')->orderByDesc('id')->limit(1);
            $variants->availableForPractice()
                ->whereIn('questions.type', [QuestionType::SingleChoice->value, QuestionType::MultipleChoice->value])
                ->where($latestResult, false);
        } else {
            $variants->forRoutinePractice()->orderByRaw(
                'CASE WHEN views.viewed_at IS NULL AND NOT EXISTS ('.$attempts->select('id')->toSql().') THEN 0 ELSE 1 END',
                $attempts->getBindings(),
            );
        }

        $variants->orderBy('views.viewed_at');
        if ($mode === 'all') {
            $variants->orderByRaw('CASE WHEN question_variants.source_key LIKE ? THEN 0 ELSE 1 END', ['curated:%']);
        }

        $variant = $variants->orderBy('lessons.position')
            ->orderBy('questions.position')->orderBy('question_variants.id')
            ->first(['question_variants.id', 'lessons.slug as lesson_slug']);
        if (!$variant) {
            return redirect()->route('groups.review', [$track->slug, $group->slug])->with(
                'review_status',
                $mode === 'incorrect' ? 'No other incorrect choices to revisit in this group.' : 'No other practice questions in this group.',
            );
        }

        return redirect()->route('practice.show', [$track->slug, $variant->lesson_slug, $variant, 'review' => $mode]);
    }
}
