<?php

namespace App\Http\Controllers;

use App\Application\Learning\LearnerProgress;
use App\Domain\Curriculum\InterviewCoverage;
use App\Models\Competency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class CompetencyController extends Controller
{
    public function __construct(private readonly LearnerProgress $progress) {}

    public function index(Request $request): JsonResponse
    {
        $completed = $this->progress->completedLessonIds($request->user()->getKey());
        $competencies = Competency::query()->with('modules.lessons')->orderBy('position')->get();

        return response()->json(['data' => $competencies->map(
            fn (Competency $competency): array => $this->payload($competency, $completed, false),
        )->values()]);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $competency = Competency::query()->with('modules.lessons.track')->where('slug', $slug)->firstOrFail();
        $completed = $this->progress->completedLessonIds($request->user()->getKey());

        if (! Schema::hasTable('interview_session_items') || ! Schema::hasTable('lab_runs')) {
            return response()->json(['data' => $this->payload($competency, $completed, true) + [
                'evidence' => ['labs' => 0, 'reviews' => 0, 'scores' => []],
            ]]);
        }
        $lessons = $competency->modules->flatMap->lessons->unique('id');
        $reviews = DB::table('interview_session_items as i')
            ->join('interview_sessions as s', 's.id', 'i.session_id')
            ->join('lesson_questions as q', 'q.id', 'i.lesson_question_id')
            ->where('s.user_id', $request->user()->id)->whereIn('q.lesson_id', $lessons->pluck('id'))
            ->where('i.status', 'assessed')->pluck('i.review')->map(fn ($json) => json_decode($json, true));
        $labs = collect(config('engineering_labs'))->whereIn('lesson', $lessons->pluck('legacy_key'))->keys();
        $runs = DB::table('lab_runs as r')->join('lab_definitions as d', 'd.id', 'r.lab_definition_id')
            ->where('r.user_id', $request->user()->id)->whereIn('d.slug', $labs)->distinct()->count('d.slug');

        return response()->json(['data' => $this->payload($competency, $completed, true) + [
            'evidence' => ['labs' => $runs, 'reviews' => $reviews->count(),
                'scores' => $reviews->isEmpty() ? [] : array_map(fn ($i) => round($reviews->avg(fn ($row) => $row[$i] ?? null), 1), range(0, $reviews->max(fn ($row) => count($row)) - 1))],
        ]]);
    }

    private function payload(Competency $competency, array $completed, bool $withLessons): array
    {
        $lessonIds = $competency->modules->flatMap->lessons->whereNull('retired_at')->pluck('id')->unique()->values();
        $completedCount = $lessonIds->filter(fn (string $id): bool => in_array($id, $completed, true))->count();
        $total = $lessonIds->count();

        return [
            'id' => $competency->id,
            'slug' => $competency->slug,
            'title' => $competency->title,
            'summary' => $competency->summary,
            'outcomes' => $competency->outcomes,
            'position' => $competency->position,
            'progress' => ['completed' => $completedCount, 'total' => $total, 'percentage' => $total ? (int) round($completedCount * 100 / $total) : 0],
            'modules' => $competency->modules->map(function ($module) use ($completed, $withLessons): array {
                $lessons = $module->lessons->whereNull('retired_at')->values();
                $moduleCompleted = $lessons->filter(fn ($lesson): bool => in_array($lesson->id, $completed, true))->count();
                $data = [
                    'id' => $module->id, 'key' => $module->module_key, 'title' => $module->title,
                    'summary' => $module->summary, 'position' => $module->position,
                    'progress' => ['completed' => $moduleCompleted, 'total' => $lessons->count()],
                ];
                if ($withLessons) {
                    $data['lessons'] = $lessons->map(fn ($lesson): array => [
                        'id' => $lesson->id, 'slug' => $lesson->slug, 'legacyKey' => $lesson->legacy_key,
                        'title' => $lesson->title, 'objective' => $lesson->objective ?? '',
                        'sortOrder' => $lesson->position, 'completed' => in_array($lesson->id, $completed, true),
                        'interviewTopics' => InterviewCoverage::headings($lesson->learning_content),
                        'track' => ['slug' => $lesson->track->slug, 'title' => $lesson->track->title],
                    ])->values();
                }

                return $data;
            })->values(),
        ];
    }
}
