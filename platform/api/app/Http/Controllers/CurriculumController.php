<?php

namespace App\Http\Controllers;

use App\Application\Assessment\AssessmentPayload;
use App\Application\Curriculum\BuildQuestionBrief;
use App\Application\Curriculum\LearningSourceRegistry;
use App\Application\Learning\LearnerProgress;
use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\ContentFingerprint;
use App\Domain\Curriculum\CurriculumMetadata;
use App\Domain\Curriculum\FocusedDesign;
use App\Domain\Curriculum\GuidedLesson;
use App\Domain\Curriculum\InterviewCoverage;
use App\Domain\Curriculum\WalletTeaching;
use App\Domain\Curriculum\TrackProjectCases;
use App\Models\Attempt;
use App\Models\DraftAnswer;
use App\Models\Lesson;
use App\Models\Track;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CurriculumController extends Controller
{
    public function __construct(
        private readonly LearningSourceRegistry $sources,
        private readonly BuildQuestionBrief $questionBriefs,
        private readonly LearnerProgress $progress,
        private readonly AssessmentPayload $assessments,
        private readonly CurriculumCatalog $catalog,
        private readonly InterviewCoverage $interviewCoverage,
    ) {}

    public function tracks(Request $request): JsonResponse
    {
        $tracks = Track::query()->whereHas('lessons', fn ($query) => $query->whereNull('retired_at'))->with(['category', 'lessons' => fn ($query) => $query
            ->whereNull('retired_at')->select('id', 'track_id', 'slug', 'legacy_key', 'title', 'objective', 'position')])
            ->orderBy('position')->get();
        $completed = $this->completedLessonIds($request);

        $practice = $this->practiceSummary();

        return response()->json(['data' => $tracks->map(fn (Track $track) => $this->trackPayload($track, $completed, $practice))]);
    }

    public function track(Request $request, string $trackSlug): JsonResponse
    {
        $trackSlug = FocusedDesign::TRACK_ALIASES[$trackSlug] ?? $trackSlug;
        $query = Track::with(['category', 'lessons' => fn ($query) => $query->whereNull('retired_at')]);
        $track = (clone $query)->where('slug', $trackSlug)->first();
        if (! $track) {
            $key = $this->catalog->originalTrackKey($trackSlug);
            abort_if($key === null, 404);
            $track = $query->where('legacy_key', $key)->firstOrFail();
        }

        $projectCases = TrackProjectCases::all($this->catalog);

        return response()->json(['data' => [
            ...$this->trackPayload($track, $this->completedLessonIds($request), $this->practiceSummary($track->id), withInterview: true),
            'projectCase' => $projectCases[$track->slug] ?? null,
        ]]);
    }

    public function lesson(Request $request, Lesson $lesson): JsonResponse
    {
        $requested = $lesson;
        $lesson = $this->lessonForRequest($request, $lesson);

        return response()->json(['data' => $this->lessonPayload(
            $lesson->load(['track', 'criteria.claims', 'visuals']),
            $request->user(),
            $requested->is($lesson) ? null : $requested,
        )]);
    }

    public function lessonBySlug(Request $request, string $trackSlug, string $lessonSlug): JsonResponse
    {
        $requested = Lesson::with(['track', 'criteria.claims', 'visuals'])
            ->whereHas('track', fn ($query) => $query->where('slug', $trackSlug))
            ->where('slug', $lessonSlug)->first();
        if (! $requested) {
            $key = $this->catalog->originalLessonKey($trackSlug, $lessonSlug);
            abort_if($key === null, 404);
            $requested = Lesson::where('legacy_key', $key)->firstOrFail();
        }
        $lesson = $this->lessonForRequest($request, $requested)->load(['track', 'criteria.claims', 'visuals']);

        return response()->json(['data' => $this->lessonPayload(
            $lesson,
            $request->user(),
            $requested->is($lesson) ? null : $requested,
        )]);
    }

    public function legacy(Request $request): JsonResponse
    {
        if ($legacyKey = $request->query('question')) {
            $lesson = Lesson::with('track')->where('legacy_key', $legacyKey)->firstOrFail();
            $lesson = $this->lessonForRequest($request, $lesson)->load('track');

            return response()->json(['data' => ['path' => "/tracks/{$lesson->track->slug}/lessons/{$lesson->slug}"]]);
        }
        $view = $request->query('view', 'dashboard');
        $paths = ['paths' => '/tracks', 'training' => '/tracks', 'dashboard' => '/dashboard', 'design' => '/guides'];

        return response()->json(['data' => ['path' => $paths[$view] ?? '/dashboard']]);
    }

    private function practiceSummary(?string $trackId = null): array
    {
        $latest = DB::table('lesson_questions')->selectRaw('lesson_id, MAX(version) AS v')->groupBy('lesson_id');
        $rows = DB::table('lesson_questions as q')
            ->joinSub($latest, 'latest', fn ($join) => $join->on('latest.lesson_id', 'q.lesson_id')->on('latest.v', 'q.version'))
            ->join('lessons as l', 'l.id', 'q.lesson_id')
            ->whereNull('l.retired_at')
            ->when($trackId, fn ($query) => $query->where('l.track_id', $trackId))
            ->selectRaw('q.lesson_id, q.difficulty, MAX(q.version) AS version, COUNT(*) AS total')
            ->groupBy('q.lesson_id', 'q.difficulty')->get();
        $summary = [];
        foreach ($rows as $row) {
            $summary[$row->lesson_id]['version'] = (int) $row->version;
            $summary[$row->lesson_id]['counts'][$row->difficulty] = (int) $row->total;
        }

        return $summary;
    }

    private function trackPayload(Track $track, array $completed, array $practice, bool $withInterview = false): array
    {
        return [
            'id' => $track->id, 'slug' => $track->slug, 'title' => $track->title,
            'titleAr' => $track->title_ar, 'description' => $track->description,
            'category' => $track->category?->name ?? 'Interview Curriculum',
            'section' => $this->catalog->sectionFor((string) $track->legacy_key),
            'lessons' => $track->lessons->map(fn (Lesson $lesson) => [
                'id' => $lesson->id, 'slug' => $lesson->slug, 'legacyKey' => $lesson->legacy_key,
                'title' => $lesson->title, 'objective' => $lesson->objective ?? '',
                'questionVersion' => $practice[$lesson->id]['version'] ?? null,
                'practiceByDifficulty' => (object) (str_starts_with((string) $lesson->legacy_key, 'track-exam:') ? [] : ($practice[$lesson->id]['counts'] ?? [])),
                'sortOrder' => $lesson->position, 'completed' => in_array($lesson->id, $completed, true),
                'isTrackExam' => $lesson->legacy_key === 'track-exam:'.$track->slug,
                'group' => FocusedDesign::group((string) $lesson->legacy_key),
                'examQuestionCount' => str_starts_with((string) $lesson->legacy_key, 'track-exam:')
                    ? count(GuidedLesson::find($lesson->legacy_key)['questions'] ?? []) : null,
                ...($withInterview ? ['interviewTopics' => InterviewCoverage::headings($lesson->learning_content)] : []),
            ]),
        ];
    }

    private function completedLessonIds(Request $request): array
    {
        if (! $request->user()) {
            return [];
        }

        return $this->progress->completedLessonIds($request->user()->getKey());
    }

    private function lessonPayload(Lesson $lesson, ?User $user, ?Lesson $retiredFrom = null): array
    {
        $concepts = DB::table('concepts')
            ->join('concept_lesson', 'concepts.id', '=', 'concept_lesson.concept_id')
            ->where('concept_lesson.lesson_id', $lesson->id)
            ->select('concepts.id', 'concepts.slug', 'concepts.title', 'concepts.group_name', 'concepts.content')->get()
            ->map(function ($concept): array {
                $content = json_decode($concept->content, true);

                return [
                    'id' => $concept->id, 'slug' => $concept->slug, 'title' => $concept->title,
                    'group' => $concept->group_name, 'intro' => $content['summary'] ?? '', 'content' => $content,
                ];
            })->all();
        $learnerState = $this->learnerState($user, $lesson);
        $brief = $this->questionBriefs->forLesson($lesson);
        $rubric = $lesson->criteria->map(fn ($criterion): array => [
            'id' => $criterion->id,
            'label' => $criterion->label,
            'description' => $criterion->description,
            'terms' => $criterion->terms ?? [],
            'claimIds' => $criterion->claims->pluck('id')->all(),
            'evidenceGroups' => $criterion->evidence_groups ?? [],
            'weight' => $criterion->weight,
            'position' => $criterion->position,
        ])->values()->all();
        $visuals = $lesson->visuals->map(fn ($visual): array => [
            'id' => $visual->id,
            'kind' => $visual->kind,
            'schemaVersion' => $visual->schema_version,
            'layout' => $visual->layout,
            'title' => $visual->title,
            'caption' => $visual->caption,
            'altText' => $visual->alt_text,
            'data' => $visual->data,
        ])->values()->all();
        $guided = GuidedLesson::find($lesson->legacy_key);
        if ($guided['teaching']['focusedPractice'] ?? false) {
            $diagram = FocusedDesign::visual((string) $lesson->legacy_key);
            $visuals = $diagram ? [$diagram] : [];
        }
        $visualIds = $guided['teaching']['visualIds'] ?? [];
        if ($visualIds !== []) {
            $visuals = [...$visuals, ...array_values(array_filter(WalletTeaching::visuals(), fn ($visual) => in_array($visual['id'], $visualIds, true)))];
        }
        $sources = $this->sources->for($lesson);
        $learningContent = $this->normalizeLearningContent($lesson, $brief);
        $learningContent['sources'] = $sources;
        $learningContent['reviewStatus'] = ContentFingerprint::reviewStatus('lesson', $lesson->id);
        $metadata = CurriculumMetadata::all($this->catalog)[$lesson->legacy_key] ?? null;
        if ($metadata) {
            $prerequisites = DB::table('lessons')->join('tracks', 'tracks.id', '=', 'lessons.track_id')
                ->whereIn('lessons.legacy_key', $metadata['prerequisiteKeys'])
                ->get(['lessons.id', 'lessons.title', 'lessons.slug', 'lessons.legacy_key', 'tracks.slug as trackSlug'])->keyBy('legacy_key');
            $metadata['prerequisites'] = array_map(fn ($key) => (array) $prerequisites[$key], $metadata['prerequisiteKeys']);
        }
        $canonicalCodeExamples = $learningContent['codeExamples'] ?? [];

        return [
            'id' => $lesson->id, 'slug' => $lesson->slug, 'legacyKey' => $lesson->legacy_key,
            'title' => $lesson->title, 'objective' => $lesson->objective ?? '', 'sortOrder' => $lesson->position,
            'completed' => $learnerState['completed'], 'explanation' => $lesson->explanation,
            'plainExplanation' => $lesson->plain_explanation ?? '', 'interviewQuestion' => $lesson->interview_question,
            'modelAnswer' => $lesson->model_answer, 'pitfall' => $lesson->pitfall ?? '', 'code' => $lesson->code,
            'solution' => $lesson->reference_solution, 'rubric' => $rubric,
            'version' => $lesson->version, 'practicalExample' => $lesson->practical_example ?? '',
            'commonMistake' => $lesson->common_mistake ?? '', 'referenceSolution' => $lesson->reference_solution ?? '',
            'concepts' => $concepts, 'sources' => $sources,
            'learningContent' => $learningContent,
            'metadata' => $metadata,
            'guidedLesson' => $guided ? $this->guidedPayload($guided) : null,
            'contentDepth' => $lesson->content_depth,
            'retiredAt' => $lesson->retired_at?->toIso8601String(),
            'supersededByLessonId' => $lesson->superseded_by_lesson_id,
            'retirementReason' => $lesson->retirement_reason,
            'canonicalPath' => "/tracks/{$lesson->track->slug}/lessons/{$lesson->slug}",
            'archive' => $lesson->retired_at ? [
                'trackSlug' => $this->archiveTrack($lesson),
                'hasPractice' => DB::table('practice_attempts')->where('user_id', $user?->id)->where('lesson_id', $lesson->id)->exists(),
                'studyTopic' => $this->interviewCoverage->archivedTopic($lesson->legacy_key),
            ] : null,
            'retiredFrom' => $retiredFrom ? [
                'id' => $retiredFrom->id,
                'title' => $retiredFrom->title,
                'reason' => $retiredFrom->retirement_reason,
                'studyTopic' => $this->interviewCoverage->archivedTopic($retiredFrom->legacy_key),
                'historyPath' => $this->hasSavedWork($user, $retiredFrom)
                    ? "/tracks/{$retiredFrom->track->slug}/lessons/{$retiredFrom->slug}?history=1" : null,
            ] : null,
            'questionBrief' => $brief,
            'learnerState' => $learnerState,
            'track' => ['id' => $lesson->track->id, 'slug' => $lesson->track->slug, 'title' => $lesson->track->title, 'titleAr' => $lesson->track->title_ar],
            'learningConcept' => $concepts[0] ?? null,
            'interview' => [
                'scenario' => $lesson->practical_example ?? '',
                'question' => $lesson->interview_question,
                'answerStructure' => $brief['answerStructure'],
                'modelAnswer' => $lesson->model_answer,
            ],
            'codeExamples' => $canonicalCodeExamples ?: ($lesson->code ? [[
                'language' => 'php', 'label' => 'Lesson example', 'code' => $lesson->code,
                'walkthrough' => 'Trace the input, guarantee, failure path, and expected result.',
            ]] : []),
            'visuals' => $visuals,
        ];
    }

    private function guidedPayload(array $guided): array
    {
        $guided = collect($guided)->except(['questions', 'trackExam', 'practiceReviewed'])->all();
        if ($guided['teaching']['focusedPractice'] ?? false) {
            return array_replace($guided, ['starter' => '', 'solution' => '', 'checks' => '', 'steps' => [], 'expected' => '', 'hint' => '']);
        }
        if (isset($guided['teaching']['examples'])) {
            $guided['teaching']['examples'] = array_values(array_filter(
                $guided['teaching']['examples'], fn ($example) => empty($example['practiceReference']),
            ));
        }

        return $guided;
    }

    private function lessonForRequest(Request $request, Lesson $lesson): Lesson
    {
        if ($lesson->retired_at && ($request->boolean('history') || FocusedDesign::archiveTrack((string) $lesson->legacy_key))) {
            return $lesson;
        }

        return $this->activeLesson($lesson);
    }

    private function archiveTrack(Lesson $lesson): string
    {
        if ($lesson->superseded_by_lesson_id) {
            return $this->activeLesson($lesson)->track->slug;
        }

        return FocusedDesign::archiveTrack((string) $lesson->legacy_key) ?? $lesson->track->slug;
    }

    private function hasSavedWork(?User $user, Lesson $lesson): bool
    {
        if (! $user) {
            return false;
        }

        return DB::table('practice_attempts')->where('user_id', $user->id)->where('lesson_id', $lesson->id)->exists()
            || DB::table('draft_answers')->where('user_id', $user->id)->where('lesson_id', $lesson->id)->where('answer', '!=', '')->exists();
    }

    private function activeLesson(Lesson $lesson): Lesson
    {
        $seen = [];
        while ($lesson->retired_at !== null) {
            abort_if(isset($seen[$lesson->id]), 500, 'A curriculum successor cycle was detected.');
            $seen[$lesson->id] = true;
            abort_unless($lesson->superseded_by_lesson_id, 410, 'This lesson was retired without a successor.');
            $lesson = Lesson::query()->findOrFail($lesson->superseded_by_lesson_id);
        }

        return $lesson;
    }

    private function normalizeLearningContent(Lesson $lesson, array $brief): array
    {
        $content = $lesson->learning_content ?: [];
        if ((int) ($content['schemaVersion'] ?? 0) >= 2) {
            return $content;
        }

        $definition = trim((string) ($content['definition'] ?? $lesson->explanation));
        $summary = trim((string) ($content['brief'] ?? $definition));
        $scenario = trim((string) ($lesson->practical_example ?? 'Apply the topic to the lesson scenario and verify the result.'));
        $pitfall = trim((string) ($lesson->pitfall ?? 'Do not accept an implementation without testing its failure behavior.'));
        $checks = collect($content['guidedQuestions'] ?? [['question' => $brief['task'], 'answer' => $lesson->model_answer]])
            ->take(4)->values()->map(fn (array $item, int $index): array => [
                'id' => 'archived-check-'.($index + 1),
                'afterSection' => $index < 2 ? 'core-idea' : 'production-use',
                'question' => (string) ($item['question'] ?? $brief['task']),
                'answer' => (string) ($item['answer'] ?? $lesson->model_answer),
                'relatedQuestionSlugs' => [],
            ])->all();
        while (count($checks) < 4) {
            $index = count($checks) + 1;
            $checks[] = [
                'id' => 'archived-check-'.$index, 'afterSection' => 'production-use',
                'question' => "Which evidence verifies {$lesson->title}?",
                'answer' => $index === 4 ? $pitfall : $definition,
                'relatedQuestionSlugs' => [],
            ];
        }
        $code = trim((string) ($lesson->code ?? '')) ?: "Topic: {$lesson->title}\nScenario: {$scenario}\nExpected result: {$definition}";

        return [
            ...$content,
            'schemaVersion' => 2, 'contentRevision' => (int) ($content['contentRevision'] ?? 0),
            'depth' => $content['depth'] ?? 'brief', 'readingMinutes' => 6,
            'topicKeywords' => $content['topicKeywords'] ?? [], 'brief' => $summary, 'definition' => $definition,
            'overview' => ['summary' => $summary, 'whyItMatters' => $scenario, 'learningOutcome' => (string) ($lesson->objective ?? $brief['task'])],
            'focusPoints' => [['id' => 'focus-definition', 'title' => 'Core idea', 'explanation' => $definition, 'relatedQuestionSlugs' => []]],
            'sections' => [
                ['id' => 'core-idea', 'kind' => 'explanation', 'level' => 'core', 'title' => 'The core idea', 'paragraphs' => [$definition], 'bullets' => [], 'relatedQuestionSlugs' => []],
                ['id' => 'worked-example', 'kind' => 'example', 'level' => 'applied', 'title' => 'Worked example', 'paragraphs' => [$scenario], 'bullets' => [], 'relatedQuestionSlugs' => []],
                ['id' => 'production-use', 'kind' => 'production', 'level' => 'production', 'title' => 'Production use', 'paragraphs' => [$pitfall], 'bullets' => $content['verificationChecklist'] ?? [], 'relatedQuestionSlugs' => []],
            ],
            'workedExample' => ['title' => "A {$lesson->title} example", 'scenario' => $scenario, 'input' => 'The scenario input.', 'decision' => $definition, 'outcome' => 'A verifiable result.', 'explanation' => $definition],
            'artifacts' => [['kind' => $lesson->code ? 'code' : 'engineering-contract', 'language' => $lesson->code ? 'text' : 'plain-text', 'label' => "{$lesson->title} artifact", 'purpose' => 'Connect the archived explanation to a concrete representation.', 'assumptions' => [], 'content' => $code, 'walkthrough' => ['Identify the input.', 'Trace the decision.', 'Verify the result.'], 'expectedResult' => $definition, 'relatedQuestionSlugs' => []]],
            'commonMistakes' => [['mistake' => $pitfall, 'consequence' => 'The expected behavior may not hold.', 'correction' => 'Test the failure directly and verify the result.']],
            'production' => ['constraints' => [$scenario], 'failure' => $pitfall, 'monitoring' => [], 'verification' => $content['verificationChecklist'] ?? []],
            'quickChecks' => $checks,
            'deepDives' => [['id' => 'archived-deep-dive', 'title' => 'Production trade-offs', 'paragraphs' => [$pitfall], 'tradeOffs' => [], 'relatedQuestionSlugs' => []]],
            'glossary' => [],
            'guidedQuestions' => $content['guidedQuestions'] ?? [],
            'mechanismSteps' => $content['mechanismSteps'] ?? [], 'productionScenarios' => $content['productionScenarios'] ?? [],
            'failureModes' => $content['failureModes'] ?? [], 'whenToUse' => $content['whenToUse'] ?? [],
            'whenNotToUse' => $content['whenNotToUse'] ?? [], 'verificationChecklist' => $content['verificationChecklist'] ?? [],
            'codeExamples' => $content['codeExamples'] ?? [],
        ];
    }

    private function learnerState(?User $user, Lesson $lesson): array
    {
        if (! $user) {
            return ['answer' => '', 'draftVersion' => null, 'completed' => false, 'assessment' => null];
        }

        $draft = DraftAnswer::query()
            ->where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();
        $attempt = Attempt::query()
            ->where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->latest('created_at')
            ->latest('id')
            ->first();
        $draftIsNewest = $draft && (! $attempt || $draft->updated_at->greaterThanOrEqualTo($attempt->created_at));

        return [
            'answer' => $draftIsNewest ? $draft->answer : ($attempt?->answer ?? $draft?->answer ?? ''),
            'draftVersion' => $draft?->version,
            'completed' => $this->progress->lessonIsCompleted($user->id, $lesson->id),
            'assessment' => $attempt ? $this->assessments->forAttempt($attempt) : null,
        ];
    }
}
