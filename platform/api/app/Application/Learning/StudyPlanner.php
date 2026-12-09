<?php

namespace App\Application\Learning;

use App\Domain\Curriculum\ProjectWalkthrough;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class StudyPlanner
{
    public function view(string $user, string $zone, ?string $month): array
    {
        $zone = DB::table('users')->where('id', $user)->value('planner_timezone') ?? $zone;
        $today = CarbonImmutable::today($zone);
        $start = CarbonImmutable::parse(($month ?? $today->format('Y-m')).'-01', $zone);
        $end = $start->addMonth();
        $utcStart = $start->utc();
        $utcEnd = $end->utc();
        $tasks = $this->tasks($user)->where(function ($query) use ($start, $end, $today, $utcStart, $utcEnd): void {
            $query->whereBetween('study_tasks.scheduled_date', [$start->toDateString(), $end->subDay()->toDateString()])
                ->orWhere(fn ($q) => $q->where('study_tasks.completed_at', '>=', $utcStart)->where('study_tasks.completed_at', '<', $utcEnd))
                ->orWhere(fn ($q) => $q->whereNull('study_tasks.completed_at')->where('study_tasks.scheduled_date', '<', $today->toDateString()));
        })->orderBy('study_tasks.scheduled_date')->orderBy('study_tasks.position')->orderBy('study_tasks.id')->get();

        $practice = DB::table('practice_attempts as a')
            ->join('lessons as original', 'original.id', '=', 'a.lesson_id')
            ->join('lessons as l', fn ($join) => $join->on('l.id', '=', DB::raw('COALESCE(original.superseded_by_lesson_id, original.id)')))
            ->join('tracks as t', 't.id', '=', 'l.track_id')
            ->where('a.user_id', $user)->where('a.planner_passed_at', '>=', $utcStart)->where('a.planner_passed_at', '<', $utcEnd)
            ->orderByDesc('a.score')->orderBy('a.id')
            ->get(['l.id as lesson_id', 'l.title', 'l.slug', 't.slug as track_slug', 'a.planner_passed_at', 'a.score'])
            ->map(fn ($row) => [
                'lessonId' => $row->lesson_id, 'title' => $row->title, 'date' => self::localDate($row->planner_passed_at, $zone),
                'href' => "/tracks/{$row->track_slug}/lessons/{$row->slug}?tab=practice", 'score' => (int) $row->score,
            ])
            ->unique(fn ($row) => $row['lessonId'].'|'.$row['date'])->values();

        return [
            'today' => $today->toDateString(), 'month' => $start->format('Y-m'), 'timezone' => $zone,
            'tasks' => $tasks->map(fn ($row) => $this->payload($row, $zone)), 'practice' => $practice,
        ];
    }

    public function add(string $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data): array {
            $zone = $this->lockAccount($user, $data['timezone']);
            $date = $data['date'] ?? CarbonImmutable::today($zone)->toDateString();
            $base = ['user_id' => $user, 'kind' => $data['kind'], 'scheduled_date' => $date];

            $rows = match ($data['kind']) {
                'lesson' => [$this->addLesson($user, $base, $data['lessonId'])],
                'project' => $this->addProject($user, $base, $data),
                default => [$this->addCustom($user, $base, $data)],
            };

            $stored = $this->tasks($user)->whereIn('study_tasks.id', $rows)->get()->keyBy('id');

            return array_map(fn ($id) => $this->payload($stored[$id], $zone), $rows);
        }, 3);
    }

    private function addLesson(string $user, array $base, string $id): string
    {
        $lesson = DB::table('lessons')->where('id', $id)->first();
        $lesson = $lesson?->superseded_by_lesson_id ? DB::table('lessons')->where('id', $lesson->superseded_by_lesson_id)->first() : $lesson;
        abort_unless($lesson, 404);
        abort_if($lesson->retired_at, 410, 'This lesson is archived. Choose an active lesson instead.');
        $equivalent = DB::table('lessons')->where('superseded_by_lesson_id', $lesson->id)->pluck('id')->push($lesson->id);
        $existing = DB::table('study_tasks')->where('user_id', $user)
            ->whereIn('lesson_id', $equivalent)->whereNull('completed_at')->value('id');

        return $existing ?? $this->insert($base + ['lesson_id' => $lesson->id, 'title' => $lesson->title]);
    }

    private function addProject(string $user, array $base, array $data): array
    {
        $slug = $data['projectSlug'];
        abort_unless(DB::table('projects')->where('slug', $slug)->exists(), 404);
        $milestones = collect(ProjectWalkthrough::for($slug)['milestones'] ?? []);
        $steps = isset($data['milestoneId'])
            ? collect($milestones->firstWhere('id', $data['milestoneId'])['tasks'] ?? [])
            : $milestones->pluck('tasks')->collapse()->where('id', $data['projectStep']);
        abort_if($steps->isEmpty(), 404);

        return $steps->map(function (array $step) use ($user, $base, $slug): string {
            $existing = DB::table('study_tasks')->where('user_id', $user)
                ->where('project_slug', $slug)->where('project_step', $step['id'])->value('id');

            return $existing ?? $this->insert($base + ['project_slug' => $slug, 'project_step' => $step['id'], 'title' => $step['title']]);
        })->values()->all();
    }

    private function addCustom(string $user, array $base, array $data): string
    {
        $existing = DB::table('study_tasks')->where('id', $data['id'])->first();
        if ($existing) {
            abort_unless($existing->user_id === $user && $existing->kind === 'custom', 409, 'This task could not be created.');

            return $existing->id;
        }

        return $this->insert($base + ['id' => $data['id'], 'title' => $data['title']]);
    }

    public function change(string $user, string $id, array $data): array
    {
        return DB::transaction(function () use ($user, $id, $data): array {
            $zone = $this->lockAccount($user, $data['timezone']);
            $task = $this->ownedTask($user, $id, $data['version']);
            $changes = [];
            if (isset($data['title'])) {
                abort_unless($task->kind === 'custom', 422, 'Only custom tasks can be renamed.');
                $changes['title'] = $data['title'];
            }
            if (isset($data['done'])) {
                abort_if($task->kind === 'lesson', 422, 'Lesson tasks are completed by passing practice.');
                $changes['completed_at'] = $data['done'] ? ($task->completed_at ?? self::timestamp()) : null;
            }
            if (isset($data['date'])) {
                abort_if($task->completed_at !== null || ($data['done'] ?? false), 409, 'Only open tasks can be moved.');
                $this->reorder($user, $id, $data['date'], $data['beforeId'] ?? null);
            }
            if ($changes !== []) {
                $this->update($id, $changes);
            }

            return $this->payload($this->tasks($user)->where('study_tasks.id', $id)->first(), $zone);
        }, 3);
    }

    public function moveOverdue(string $user, string $timezone): void
    {
        DB::transaction(function () use ($user, $timezone): void {
            $zone = $this->lockAccount($user, $timezone);
            $today = CarbonImmutable::today($zone)->toDateString();
            $ids = DB::table('study_tasks')->where('user_id', $user)->whereNull('completed_at')
                ->where('scheduled_date', '<', $today)->orderBy('scheduled_date')->orderBy('position')->orderBy('id')->pluck('id');
            $position = $this->nextPosition($user, $today);
            foreach ($ids as $id) {
                $this->update($id, ['scheduled_date' => $today, 'position' => $position++]);
            }
        }, 3);
    }

    public function remove(string $user, string $id, int $version, string $zone): void
    {
        DB::transaction(function () use ($user, $id, $version, $zone): void {
            $this->lockAccount($user, $zone);
            $task = $this->ownedTask($user, $id, $version);
            abort_if($task->completed_at !== null, 409, 'Reopen this task before removing it.');
            DB::table('study_tasks')->where('id', $id)->delete();
        }, 3);
    }

    private function reorder(string $user, string $id, string $date, ?string $before): void
    {
        $open = DB::table('study_tasks')->where('user_id', $user)->where('scheduled_date', $date)
            ->whereNull('completed_at')->where('id', '!=', $id)->orderBy('position')->orderBy('id')->pluck('id');
        $index = $before === null ? $open->count() : $open->search($before, true);
        abort_if($index === false, 409, 'The task order changed. Try the move again.');
        $open->splice($index, 0, [$id]);
        foreach ($open as $position => $taskId) {
            DB::table('study_tasks')->where('id', $taskId)
                ->where(fn ($query) => $query->where('scheduled_date', '!=', $date)->orWhere('position', '!=', $position))
                ->update($this->versioned(['scheduled_date' => $date, 'position' => $position]));
        }
    }

    private function lockAccount(string $user, string $timezone): string
    {
        $zone = DB::table('users')->where('id', $user)->lockForUpdate()->value('planner_timezone');
        if ($zone === null) {
            DB::table('users')->where('id', $user)->update(['planner_timezone' => $timezone]);
        }

        return $zone ?? $timezone;
    }

    private function ownedTask(string $user, string $id, int $version): object
    {
        $task = DB::table('study_tasks')->where('user_id', $user)->where('id', $id)->first();
        abort_unless($task, 404);
        abort_if((int) $task->version !== $version, 409, 'This task changed. Review the refreshed task and try again.');

        return $task;
    }

    private function insert(array $task): string
    {
        $id = $task['id'] ?? (string) Str::uuid();
        $now = self::timestamp();
        DB::table('study_tasks')->insert($task + [
            'id' => $id, 'position' => $this->nextPosition($task['user_id'], $task['scheduled_date']),
            'created_at' => $now, 'updated_at' => $now,
        ]);

        return $id;
    }

    private function nextPosition(string $user, string $date): int
    {
        $last = DB::table('study_tasks')->where('user_id', $user)->where('scheduled_date', $date)->max('position');

        return $last === null ? 0 : $last + 1;
    }

    private function update(string $id, array $changes): void
    {
        DB::table('study_tasks')->where('id', $id)->update($this->versioned($changes));
    }

    private function versioned(array $changes): array
    {
        return $changes + ['version' => DB::raw('version + 1'), 'updated_at' => self::timestamp()];
    }

    private function tasks(string $user): \Illuminate\Database\Query\Builder
    {
        return DB::table('study_tasks')->where('study_tasks.user_id', $user)
            ->leftJoin('lessons as original', 'original.id', '=', 'study_tasks.lesson_id')
            ->leftJoin('lessons as l', fn ($join) => $join->on('l.id', '=', DB::raw('COALESCE(original.superseded_by_lesson_id, original.id)')))
            ->leftJoin('tracks as t', 't.id', '=', 'l.track_id')
            ->select('study_tasks.*', 'l.title as lesson_title', 'l.slug as lesson_slug', 'l.retired_at as lesson_retired_at', 't.slug as track_slug');
    }

    private function payload(object $row, string $zone): array
    {
        return [
            'id' => $row->id, 'kind' => $row->kind, 'title' => $row->lesson_title ?? $row->title,
            'date' => $row->scheduled_date, 'position' => (int) $row->position, 'version' => (int) $row->version,
            'completedDate' => $row->completed_at ? self::localDate($row->completed_at, $zone) : null,
            'lessonId' => $row->lesson_id,
            'archivedLesson' => (bool) $row->lesson_retired_at,
            'href' => match (true) {
                $row->lesson_slug !== null => "/tracks/{$row->track_slug}/lessons/{$row->lesson_slug}",
                $row->project_slug !== null => "/projects/{$row->project_slug}#task-{$row->project_step}",
                default => null,
            },
        ];
    }

    private static function localDate(string $utc, string $zone): string
    {
        return CarbonImmutable::parse($utc, 'UTC')->setTimezone($zone)->toDateString();
    }

    public static function timestamp(): string
    {
        return CarbonImmutable::now('UTC')->format('Y-m-d H:i:s.u');
    }
}
