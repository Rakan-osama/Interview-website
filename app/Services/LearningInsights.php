<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LearningInsights
{
    private function grades(User $user): Builder
    {
        return DB::table('mcq_attempts as a')
            ->join('question_variants as v', 'v.id', '=', 'a.question_variant_id')
            ->join('questions as q', 'q.id', '=', 'v.question_id')
            ->join('lessons as l', 'l.id', '=', 'q.lesson_id')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->where('a.user_id', $user->id)->whereNull('l.retired_at')->whereNull('v.withdrawal_reason')
            ->whereIn('q.type', ['single_choice', 'multiple_choice'])->whereNotNull('a.is_correct');
    }

    public function scores(User $user, ?CarbonImmutable $start = null): Collection
    {
        return $this->grades($user)->join('tracks as t', 't.id', '=', 'g.track_id')
            ->when($start, fn ($query) => $query->where('a.answered_at', '>=', $start->utc()))
            ->groupBy('t.slug', 't.title')
            ->selectRaw('t.slug, t.title, COUNT(*) as attempts, SUM(a.is_correct) as correct,
                COUNT(DISTINCT q.id) as questions, AVG(a.is_correct) * 100 as score')
            ->orderByDesc('score')->orderBy('t.title')->get()->keyBy('slug');
    }

    public function dashboard(User $user, int $range): array
    {
        $zone = in_array($user->timezone, timezone_identifiers_list(), true) ? $user->timezone : 'UTC';
        $today = CarbonImmutable::today($zone);
        $start = $today->subDays($range - 1);
        $days = [];
        for ($day = $start; $day <= $today; $day = $day->addDay()) {
            $days[$day->toDateString()] = ['lessons' => 0, 'quizzes' => 0];
        }
        $completed = DB::table('lesson_progress as p')->join('lessons as l', 'l.id', '=', 'p.lesson_id')
            ->where('p.user_id', $user->id)->whereNull('l.retired_at')->whereNotNull('p.completed_at')
            ->selectRaw("p.completed_at as stamp, 'lessons' as kind");
        $events = $this->grades($user)->whereNotNull('a.answered_at')
            ->selectRaw("a.answered_at as stamp, 'quizzes' as kind")->unionAll($completed);
        // Aggregate in SQL for UTC. PHP handles local midnight and DST without
        // requiring timezone tables in XAMPP's MariaDB installation.
        if ($zone === 'UTC') {
            $events = DB::query()->fromSub($events, 'events')
                ->selectRaw('DATE(stamp) as stamp, kind, COUNT(*) as total')
                ->groupByRaw('DATE(stamp), kind');
        }
        $active = [];
        foreach ($events->cursor() as $event) {
            $date = $zone === 'UTC' ? $event->stamp : CarbonImmutable::parse($event->stamp, 'UTC')->setTimezone($zone)->toDateString();
            $active[$date] = true;
            if (isset($days[$date])) {
                $days[$date][$event->kind] += $event->total ?? 1;
            }
        }
        krsort($active);
        $run = $longest = $streak = 0;
        $expected = null;
        foreach (array_keys($active) as $date) {
            $run = $date === $expected ? $run + 1 : 1;
            $expected = CarbonImmutable::parse($date, $zone)->subDay()->toDateString();
            $longest = max($run, $longest);
            if ($date === $today->subDays($streak)->toDateString()) {
                $streak++;
            }
        }
        $scores = $this->scores($user, $start);
        $attempts = $scores->sum('attempts');
        $accuracy = $attempts ? round(100 * $scores->sum('correct') / $attempts, 1) : null;
        $summary = DB::table('interview_results')->where('user_id', $user->id)
            ->where('recorded_at', '>=', $start->utc())
            ->selectRaw('COUNT(DISTINCT question_variant_id) as covered,
                COUNT(CASE WHEN outcome = ? THEN 1 END) as correct,
                COUNT(CASE WHEN outcome = ? THEN 1 END) as incorrect,
                COUNT(CASE WHEN outcome = ? THEN 1 END) as confident,
                COUNT(CASE WHEN outcome = ? THEN 1 END) as review',
                ['correct', 'incorrect', 'confident', 'review'])->first();
        $covered = $summary->covered;
        $interview = $covered ? collect((array) $summary) : collect();

        return compact('zone', 'range', 'days', 'streak', 'longest', 'scores', 'attempts', 'accuracy', 'interview', 'covered');
    }
}
