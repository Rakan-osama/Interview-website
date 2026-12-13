<?php

namespace App\Domain\Assessment;

use Illuminate\Support\Facades\DB;

final class InterviewSelection
{
    public const MODES = ['topic', 'mixed', 'adaptive', 'timed', 'role', 'sql', 'review', 'design', 'weakness', 'mistakes', 'sealed'];

    /** A constrained pool is frozen at session creation. Only issued questions count as exposure. */
    public function select(array $ids, string $userId, string $mode, int $limit, ?object $previous = null): array
    {
        if (! $ids || $limit < 1) {
            return [];
        }
        $history = DB::table('interview_session_items as i')
            ->join('interview_sessions as s', 's.id', 'i.session_id')
            ->join('lesson_questions as q', 'q.id', 'i.lesson_question_id')
            ->where('s.user_id', $userId)->orderBy('s.started_at')->orderBy('i.ordinal')
            ->get(['i.lesson_question_id','i.critical_mistake','i.choice_correct','i.review','q.lesson_id','q.slug']);
        $seen = $weak = [];
        $practice = DB::table('question_responses as r')
            ->join('practice_attempts as a', 'a.id', 'r.practice_attempt_id')
            ->join('lesson_questions as q', 'q.id', 'r.lesson_question_id')
            ->where('a.user_id', $userId)->whereNotNull('r.submitted_at')
            ->orderBy('r.submitted_at')->orderBy('r.id')
            ->get(['q.lesson_id', 'q.slug', 'q.type', 'r.score']);
        $decisions = [];
        foreach ($practice as $response) {
            $identity = $response->lesson_id.'/'.$response->slug;
            $seen[$identity] = ($seen[$identity] ?? 0) + 1;
            if ($response->type === 'single_choice' && $response->score !== null) {
                $decisions[$response->lesson_id][$identity] = (int) $response->score === 0;
            }
        }
        foreach ($decisions as $lesson => $misses) {
            $weak[$lesson] = in_array(true, $misses, true);
        }
        foreach ($history as $item) {
            $identity = $item->lesson_id.'/'.$item->slug;
            $seen[$identity] = ($seen[$identity] ?? 0) + 1;
            $scores = json_decode($item->review ?? 'null', true);
            if ($scores || $item->choice_correct !== null) {
                $weak[$item->lesson_id] = $item->critical_mistake || (int) ($item->choice_correct ?? 1) === 0
                    || ($scores && min($scores) < 3);
            }
        }

        $pool = DB::table('lesson_questions as q')
            ->leftJoin('question_profiles as p', 'q.id', 'p.lesson_question_id')
            ->whereIn('q.id', $ids)->get(['q.id','q.lesson_id','q.type','q.difficulty','q.slug','p.family','p.approach','p.review_status']);
        $last = $previous ? DB::table('lesson_questions')->find($previous->lesson_question_id) : null;
        $review = json_decode($previous->review ?? 'null', true);
        $branch = 'Explore a different competency';
        $target = null;
        if ($review && $last) {
            if ($previous->critical_mistake || (int) ($previous->choice_correct ?? 1) === 0 || $review[0] < 2) {
                $target = 'diagnose';
                $branch = 'Revisit the underlying rule after a missed decision';
            } elseif (min($review) < 3) {
                $target = ['correctness','mechanism','application','trade-offs','verification'][array_search(min($review), $review)];
                $branch = 'Revisit '.$target.' from your review';
            } else {
                $target = 'extend';
                $branch = 'Apply the idea under a harder constraint';
            }
        }
        $ranked = [];
        foreach ($pool as $q) {
            $weakTopic = $weak[$q->lesson_id] ?? false;
            if ($mode === 'weakness' && ! $weakTopic) {
                continue;
            }
            $exposure = $seen[$q->lesson_id.'/'.$q->slug] ?? 0;
            $score = -min($exposure, 8) * 12 + ($q->review_status === 'reviewed' ? 7 : 0);
            $reason = $exposure ? 'Previously issued within your filters' : 'Unseen question within your filters';
            if ($weakTopic && in_array($mode, ['weakness','adaptive'], true)) {
                $score += 10;
                $reason = 'Earlier evidence needs review';
            }
            if ($target) {
                $related = $q->lesson_id === $last->lesson_id;
                $challenge = in_array($q->difficulty, ['senior','production','advanced'], true);
                $fit = match ($target) {
                    'diagnose','correctness' => $q->type === 'single_choice' && ! $challenge,
                    'mechanism' => in_array($q->approach, ['mechanism','prediction','comparison'], true),
                    'application' => $q->type === 'artifact_analysis',
                    'verification' => in_array($q->approach, ['verification','debugging','implementation'], true),
                    'trade-offs','extend' => $challenge || in_array($q->approach, ['decision','trade-offs'], true),
                };
                $score += ($related ? 48 : 0) + ($fit ? 32 : 0);
                $reason = $fit && $related ? $branch : ($related ? 'Another angle on the same lesson' : 'Closest available question within your filters');
            }
            $ranked[] = [$score, $q, $reason];
        }
        // Break equally ranked ties without privileging authoring order.
        shuffle($ranked);
        usort($ranked, fn ($a,$b) => $b[0] <=> $a[0]);
        $selected = $deferred = $families = [];
        foreach ($ranked as [, $q, $reason]) {
            $key = $mode === 'mixed' ? $q->lesson_id : ($q->family ?? $q->id);
            if (isset($families[$key])) {
                $deferred[] = [$q->id, $reason];
                continue;
            }
            $families[$key] = true;
            $selected[] = [$q->id, $reason];
            if (count($selected) === $limit) break;
        }

        return array_slice([...$selected, ...$deferred], 0, $limit);
    }
}
