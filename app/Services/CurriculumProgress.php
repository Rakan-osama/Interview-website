<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CurriculumProgress
{
    private const LEVELS = ['Junior', 'Mid-Level', 'Senior'];

    public function for(User $owner): array
    {
        $rows = DB::table('lessons')
            ->join('lesson_groups', 'lesson_groups.id', '=', 'lessons.lesson_group_id')
            ->join('tracks', 'tracks.id', '=', 'lesson_groups.track_id')
            ->join('domains', 'domains.id', '=', 'tracks.domain_id')
            ->leftJoin('lesson_progress as progress', function (JoinClause $join) use ($owner): void {
                $join->on('progress.lesson_id', '=', 'lessons.id')->where('progress.user_id', $owner->id);
            })
            ->whereNull('lessons.retired_at')
            ->groupBy('domains.id', 'domains.title', 'domains.position', 'tracks.id', 'tracks.slug', 'tracks.title', 'tracks.position', 'lessons.level')
            ->orderBy('domains.position')->orderBy('domains.id')->orderBy('tracks.position')->orderBy('tracks.id')
            ->select(['tracks.id as track_id', 'tracks.slug', 'tracks.title', 'domains.id as domain_id', 'domains.title as domain', 'lessons.level'])
            ->selectRaw('COUNT(*) AS total, COUNT(progress.completed_at) AS completed')
            ->selectRaw('COUNT(CASE WHEN progress.last_opened_at IS NOT NULL OR progress.completed_at IS NOT NULL THEN 1 END) AS studied')
            ->get();

        $tracks = $rows->groupBy('track_id')->map(function (Collection $levels): array {
            $track = $levels->first();
            $totals = $this->totals($levels);
            if ($track->slug === FintechCurriculum::SLUG) {
                $core = $levels->where('level', '!=', 'Specialized');
                $totals = $this->totals($core->push((object) [
                    'total'=>max(0, FintechCurriculum::CORE_COUNT - $core->sum('total')),
                    'completed'=>0, 'studied'=>0,
                ]));
            }

            return [
                'id' => $track->track_id, 'slug' => $track->slug, 'title' => $track->title,
                'domain_id' => $track->domain_id, 'domain' => $track->domain,
            ] + $totals;
        });

        $domains = $rows->groupBy('domain_id')->map(fn (Collection $lessons) => [
            'title' => $lessons->first()->domain,
            'tracks' => $tracks->where('domain_id', $lessons->first()->domain_id),
        ] + $this->totals($lessons));

        return ['overall' => $this->totals($rows), 'domains' => $domains, 'milestones' => $this->milestones($rows->where('slug', '!=', FintechCurriculum::SLUG)->groupBy('level'))];
    }

    public function recent(User $owner): Collection
    {
        return DB::table('lesson_progress as p')
            ->join('lessons as l', 'p.lesson_id', '=', 'l.id')
            ->join('lesson_groups as g', 'l.lesson_group_id', '=', 'g.id')
            ->join('tracks as t', 'g.track_id', '=', 't.id')
            ->where('p.user_id', $owner->id)->whereNull('l.retired_at')
            ->whereNotNull('p.last_opened_at')->orderByDesc('p.last_opened_at')->orderByDesc('l.id')
            ->limit(5)->get(['l.title', 'l.slug', 't.slug as track', 'p.completed_at', 'p.last_opened_at']);
    }

    public function assessed(User $owner): int
    {
        return DB::table('mcq_attempts as a')
            ->join('question_variants as v', 'a.question_variant_id', '=', 'v.id')
            ->join('questions as q', 'v.question_id', '=', 'q.id')
            ->join('lessons as l', 'q.lesson_id', '=', 'l.id')
            ->where('a.user_id', $owner->id)->whereNotNull('a.is_correct')
            ->whereIn('q.type', ['single_choice', 'multiple_choice'])
            ->whereNull('l.retired_at')->distinct()->count('l.id');
    }

    public function studyLinks(User $owner): array
    {
        $visit = DB::table('lesson_progress as progress')
            ->join('lessons', 'lessons.id', '=', 'progress.lesson_id')
            ->join('lesson_groups', 'lesson_groups.id', '=', 'lessons.lesson_group_id')
            ->join('tracks', 'tracks.id', '=', 'lesson_groups.track_id')
            ->where('progress.user_id', $owner->id)->whereNotNull('progress.last_opened_at')->whereNull('lessons.retired_at')
            ->orderByDesc('progress.last_opened_at')->orderByDesc('progress.lesson_id')
            ->first([
                'progress.lesson_id', 'progress.completed_at', 'lessons.title', 'lessons.slug',
                'lessons.position as lesson_position', 'lesson_groups.id as group_id', 'lesson_groups.position as group_position',
                'lesson_groups.track_id', 'tracks.slug as track_slug',
            ]);
        $resume = $visit && $visit->completed_at === null
            ? ['title' => $visit->title, 'lesson' => $visit->slug, 'track' => $visit->track_slug]
            : null;

        $incomplete = Lesson::query()->join('lesson_groups', 'lesson_groups.id', '=', 'lessons.lesson_group_id')
            ->join('tracks', 'tracks.id', '=', 'lesson_groups.track_id')
            ->join('domains', 'domains.id', '=', 'tracks.domain_id')
            ->whereNull('lessons.retired_at')
            ->whereDoesntHave('progress', fn ($query) => $query->where('user_id', $owner->id)->whereNotNull('completed_at'))
            ->when($resume, fn ($query) => $query->where('lessons.id', '!=', $visit->lesson_id))
            ->orderBy('domains.position')->orderBy('domains.id')->orderBy('tracks.position')->orderBy('tracks.id')
            ->orderBy('lesson_groups.position')->orderBy('lesson_groups.id')->orderBy('lessons.position')->orderBy('lessons.id')
            ->select(['lessons.title', 'lessons.slug', 'tracks.slug as track_slug']);
        $next = null;
        if ($visit) {
            $next = (clone $incomplete)->where('tracks.id', $visit->track_id)
                ->whereRaw('(lesson_groups.position, lesson_groups.id, lessons.position, lessons.id) > (?, ?, ?, ?)',
                    [$visit->group_position, $visit->group_id, $visit->lesson_position, $visit->lesson_id])->first();
        }
        $next ??= $incomplete->first();

        return [
            'resume' => $resume,
            'next' => $next ? ['title' => $next->title, 'lesson' => $next->slug, 'track' => $next->track_slug] : null,
        ];
    }

    private function milestones(Collection $levels): array
    {
        $milestones = [];
        $priorReached = true;
        foreach (self::LEVELS as $level) {
            $coverage = $this->totals($levels->get($level, collect()));
            $reached = $priorReached && $coverage['total'] > 0 && $coverage['remaining'] === 0;
            $milestones[$level] = $coverage + ['reached' => $reached];
            $priorReached = $reached;
        }

        return $milestones;
    }

    private function totals(Collection $rows): array
    {
        $total = (int) $rows->sum('total');
        $completed = (int) $rows->sum('completed');
        $studied = (int) $rows->sum('studied');

        return [
            'total' => $total,
            'completed' => $completed,
            'remaining' => $total - $completed,
            'unstudied' => $total - $studied,
            'percent' => $total === 0 ? 0 : intdiv($completed * 100, $total),
            'status' => $total > 0 && $completed === $total ? 'Completed' : ($studied > 0 ? 'In progress' : 'Not started'),
        ];
    }
}
