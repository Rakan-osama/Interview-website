<?php

namespace App\Console\Commands;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\Catalog\CurriculumValidationException;
use App\Domain\Curriculum\Catalog\CurriculumValidator;
use App\Domain\Curriculum\Catalog\LessonContentCompiler;
use App\Domain\Curriculum\CurriculumMetadata;
use App\Domain\Curriculum\FocusedDesign;
use App\Domain\Curriculum\GuidedLesson;
use App\Domain\Curriculum\InterviewCoverage;
use App\Domain\Curriculum\ProjectWalkthrough;
use App\Domain\Curriculum\TrackProjectCases;
use App\Infrastructure\AI\DeterministicRubricEvaluator;
use App\Models\Lesson;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

final class AuditCurriculum extends Command
{
    private const REQUIRED_CURRICULUM_ADDITIONS = [
        'consumer-driven-api-contract-testing',
        'trace-context-across-api-and-queue',
        'openapi-contract-validation-in-ci',
        'transactional-outbox-recovery-and-replay',
        'accessible-forms-and-validation-feedback',
    ];

    private const APPROVED_SOURCE_HOSTS = [
        'cse.hkust.edu.hk', 'www.cs.cmu.edu', 'www.joelonsoftware.com', 'mariadb.com',
        'careers.microsoft.com', 'www.atlassian.com',
        'pages.cs.wisc.edu', 'lamport.azurewebsites.net', 'genai.owasp.org', 'semver.org',
        'sqlite.org', 'www.pgbouncer.org', 'www.php-fig.org', 'phpstan.org', 'dspace.mit.edu',
        'abseil.io', 'blog.cleancoder.com',
        'agilealliance.org',
        'alistair.cockburn.us',
        'avro.apache.org',
        'aws.amazon.com',
        'bpb-us-e1.wpmucdn.com',
        'cheatsheetseries.owasp.org',
        'dev.mysql.com',
        'docs.aws.amazon.com',
        'spec.openapis.org',
        'docs.pact.io',
        'docs.docker.com',
        'docs.github.com',
        'docs.nginx.com',
        'docs.stripe.com',
        'docs.tigerbeetle.com',
        'fetch.spec.whatwg.org',
        'getcomposer.org',
        'git-scm.com',
        'google.aip.dev',
        'google.github.io',
        'grafana.com',
        'groups.csail.mit.edu',
        'hypothesis.readthedocs.io',
        'infection.github.io',
        'jepsen.io',
        'json-schema.org',
        'kafka.apache.org',
        'kubernetes.io',
        'laravel.com',
        'learn.microsoft.com',
        'martinfowler.com',
        'ocw.mit.edu',
        'openid.net',
        'opentelemetry.io',
        'owasp.org',
        'pages.nist.gov',
        'redis.io',
        'refactoring.guru',
        'reproducible-builds.org',
        'sandimetz.com',
        'sre.google',
        'www.cognitect.com',
        'www.finops.org',
        'www.informit.com',
        'www.nasa.gov',
        'www.nist.gov',
        'www.php.net',
        'www.postgresql.org',
        'www.rfc-editor.org',
        'www.w3.org',
    ];

    protected $signature = 'curriculum:audit {--links : Send requests to every source URL} {--guided-complete : Require guided coverage for every active lesson} {--teaching-complete : Require expanded examples and project cases throughout the catalog} {--practice-reviewed-complete : Require focused practice revisions for every teaching lesson}';

    protected $description = 'Validate the canonical catalog, published content, evidence, sources, diagrams, and answers.';

    public function handle(DeterministicRubricEvaluator $evaluator, CurriculumCatalog $catalog, CurriculumValidator $validator): int
    {
        $failures = [];
        $inventory = require database_path('curriculum/inventory.php');
        $catalogLessons = $catalog->lessons();
        try {
            $validator->validate($catalogLessons);
        } catch (CurriculumValidationException $exception) {
            array_push($failures, ...$exception->errors);
        }
        $catalogKeys = collect($catalogLessons)->pluck('legacyKey')->sort()->values()->all();
        $publishedKeys = DB::table('lessons')->whereNull('retired_at')->pluck('legacy_key')->sort()->values()->all();
        if ($catalogKeys !== $publishedKeys) {
            $failures[] = 'Published active lesson keys do not exactly match the canonical catalog.';
        }
        if ($this->option('guided-complete')) {
            if (count($catalogLessons) !== $inventory['lessons']) {
                $failures[] = 'The publication inventory expects '.$inventory['lessons'].' lessons; the catalog contains '.count($catalogLessons).'.';
            }
            $missingAdditions = array_diff(self::REQUIRED_CURRICULUM_ADDITIONS, collect($catalogLessons)->pluck('slug')->all());
            if ($missingAdditions !== []) {
                $failures[] = 'Required curriculum additions are missing: '.implode(', ', $missingAdditions).'.';
            }
        }
        if (count($catalog->tracks()) !== $inventory['tracks']
            || DB::table('lessons')->whereNull('retired_at')->distinct()->count('track_id') !== $inventory['tracks']) {
            $failures[] = "Expected {$inventory['tracks']} active tracks in the catalog and database.";
        }
        foreach (['concepts', 'competencies', 'feature_guides', 'resources', 'projects'] as $table) {
            $this->expectCount($failures, $table, $inventory[$table]);
        }
        array_push($failures, ...CurriculumMetadata::validate(CurriculumMetadata::all($catalog)));

        $schemaV3 = DB::table('concepts')->where('content', 'like', '%"schemaVersion":3%')->count();
        if ($schemaV3 !== $inventory['concepts']) {
            $failures[] = "Expected {$inventory['concepts']} schema-v3 concepts; found {$schemaV3}.";
        }
        $placeholders = DB::table('concepts')->where('content', 'like', '%Decision pseudocode%')->count();
        if ($placeholders > 0) {
            $failures[] = "Found {$placeholders} placeholder pseudocode records.";
        }
        $this->auditSources($failures);
        $this->auditClaims($failures);
        $this->auditVisuals($failures);
        $this->auditCanonicalContent($failures, $evaluator);
        $this->auditDeliveryContent($failures, $evaluator);
        $this->auditPracticeQuestions($failures);
        $this->auditTeaching($catalog, $failures);
        $this->auditInterviewCoverage($catalogLessons, app(InterviewCoverage::class), $failures);
        array_push($failures, ...ProjectWalkthrough::validate());
        $this->auditEncoding($failures);
        $this->auditExactParagraphDuplicates($failures);
        if ($this->option('links')) {
            $this->auditLinks($failures);
        }

        if ($failures !== []) {
            foreach ($failures as $failure) {
                $this->error($failure);
            }
            $this->error('Curriculum audit failed with '.count($failures).' issue(s).');

            return self::FAILURE;
        }
        $this->info('Curriculum audit passed: '.count($catalogLessons).' catalog lessons with validated content, practice, evidence, sources, and projects.');

        return self::SUCCESS;
    }

    private function auditInterviewCoverage(array $lessons, InterviewCoverage $coverage, array &$failures): void
    {
        if ($errors = $coverage->validate($lessons)) {
            array_push($failures, ...$errors);

            return;
        }
        $published = DB::table('lessons')->whereNull('retired_at')->pluck('learning_content', 'legacy_key');
        $points = $teaching = $exams = 0;
        foreach ($lessons as $lesson) {
            $content = json_decode($published[$lesson->legacyKey] ?? 'null', true, flags: JSON_THROW_ON_ERROR) ?? [];
            $topics = $coverage->topics($lesson);
            $examTopics = $coverage->examTopics($lesson);
            if (($content['interviewTopics'] ?? []) != $topics || ($content['interviewExamTopics'] ?? []) != $examTopics) {
                $failures[] = "{$lesson->legacyKey} interview checklist does not match the published syllabus.";

                continue;
            }
            $points += count($topics);
            $teaching += (int) ($topics !== []);
            $exams += (int) ($examTopics !== []);
        }
        $this->info("Interview coverage: {$points} points across {$teaching} teaching lessons, with {$exams} exam review lists.");
    }

    private function auditTeaching(CurriculumCatalog $catalog, array &$failures): void
    {
        $projectCases = TrackProjectCases::all($catalog);
        $totalTracks = $totalLessons = $expanded = $withProject = 0;
        foreach ($catalog->tracks() as $track) {
            $totalTracks++;
            $slug = $track['track']['slug'];
            if ($case = $projectCases[$slug] ?? null) {
                $withProject++;
                foreach (['title', 'source', 'constraint', 'failure', 'verification', 'code'] as $field) {
                    if (trim((string) ($case[$field] ?? '')) === '') {
                        $failures[] = "{$slug} has an incomplete project case.";
                        break;
                    }
                }
            }
            foreach ($track['lessons'] as $lesson) {
                $key = $lesson['legacyKey'];
                if (str_starts_with($key, 'track-exam:')) {
                    continue;
                }
                $totalLessons++;
                $guided = GuidedLesson::find($key);
                if (! isset($guided['teaching'])) {
                    continue;
                }
                $teaching = $guided['teaching'];
                $examples = collect($teaching['examples'] ?? []);
                $sections = collect($teaching['sections'] ?? []);
                if (! filled($teaching['presentation'] ?? null) || ! filled($teaching['interview']['answer'] ?? null)
                    || empty($teaching['interview']['followUps'])
                    || $examples->pluck('code')->unique()->count() < 2
                    || $examples->contains(fn ($example) => ! filled($example['expected'] ?? null) || ! filled($example['walkthrough'] ?? null))
                    || $sections->count() < 2 || $sections->contains(fn ($section) => ! filled($section['text'] ?? null))) {
                    $failures[] = "{$key} must have two distinct worked examples and substantive explanation sections.";
                } else {
                    $expanded++;
                }
            }
        }
        $this->info("Expanded teaching: {$expanded}/{$totalLessons} lessons. Applied track cases: {$withProject}/{$totalTracks} tracks.");
        if ($this->option('teaching-complete') && ($expanded !== $totalLessons || $withProject !== $totalTracks)) {
            $failures[] = 'Expanded teaching and real project case coverage is incomplete.';
        }
    }

    private function expectCount(array &$failures, string $table, int $expected): void
    {
        $actual = DB::table($table)->count();
        if ($actual !== $expected) {
            $failures[] = "Expected {$expected} records in {$table}; found {$actual}.";
        }
    }

    private function auditSources(array &$failures): void
    {
        foreach (DB::table('lessons')->whereNull('retired_at')->get(['id', 'legacy_key', 'content_depth']) as $lesson) {
            $minimum = 2;
            $actual = DB::table('content_source_links')->where('resource_type', 'lesson')
                ->where('resource_id', $lesson->id)->count();
            if ($actual < $minimum) {
                $failures[] = "{$lesson->legacy_key} has {$actual} source(s); {$lesson->content_depth} lessons require {$minimum}.";
            }
        }
        foreach (DB::table('content_sources')->get() as $source) {
            $host = parse_url($source->url, PHP_URL_HOST);
            if (! is_string($host) || $host === '' || ! $source->section_locator || ! $source->applicable_version || ! $source->reviewed_at) {
                $failures[] = "Source {$source->source_key} has incomplete metadata.";
            } elseif (! in_array(mb_strtolower($host), self::APPROVED_SOURCE_HOSTS, true)) {
                $failures[] = "Source {$source->source_key} uses unapproved host {$host}.";
            }
        }
    }

    private function auditClaims(array &$failures): void
    {
        $missingSources = DB::table('concept_claims')->whereNotExists(function ($query): void {
            $query->selectRaw('1')->from('concept_claim_source')
                ->whereColumn('concept_claim_source.concept_claim_id', 'concept_claims.id');
        })->count();
        if ($missingSources > 0) {
            $failures[] = "{$missingSources} canonical claims have no direct source linkage.";
        }
        $missingRubric = DB::table('rubric_criteria')
            ->whereExists(fn ($query) => $query->selectRaw('1')->from('concept_lesson')
                ->whereColumn('concept_lesson.lesson_id', 'rubric_criteria.lesson_id'))
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')->from('rubric_criterion_claim')
                    ->whereColumn('rubric_criterion_claim.rubric_criterion_id', 'rubric_criteria.id');
            })->count();
        if ($missingRubric > 0) {
            $failures[] = "{$missingRubric} rubric criteria are not linked to claims.";
        }
    }

    private function auditVisuals(array &$failures): void
    {
        $duplicates = DB::table('lesson_visuals')->select('fingerprint')->whereNotNull('fingerprint')
            ->groupBy('fingerprint')->havingRaw('COUNT(*) > 1')->get();
        if ($duplicates->isNotEmpty()) {
            $failures[] = $duplicates->count().' diagram fingerprints are duplicated.';
        }
        $invalid = DB::table('lesson_visuals')->where(function ($query): void {
            $query->whereNull('caption')->orWhere('caption', '')->orWhereNull('alt_text')->orWhere('alt_text', '');
        })->count();
        if ($invalid > 0) {
            $failures[] = "{$invalid} diagrams are missing a caption or text alternative.";
        }
    }

    private function auditDeliveryContent(array &$failures, DeterministicRubricEvaluator $evaluator): void
    {
        $lessons = Lesson::query()->with('criteria')->whereHas('track', fn ($query) => $query->where('legacy_key', 'se:delivery-engineering'))->get();
        if ($lessons->isEmpty()) {
            $failures[] = 'The delivery-engineering track has no lessons.';

            return;
        }
        foreach ($lessons as $lesson) {
            $words = str_word_count(strip_tags($lesson->model_answer));
            if ($words < 60 || $words > 240) {
                $failures[] = "{$lesson->title} compatibility answer has {$words} words; expected 60-240.";
            }
            if (preg_match('/[.!?]$/u', trim(strip_tags($lesson->model_answer))) !== 1) {
                $failures[] = "{$lesson->title} compatibility answer ends in an incomplete sentence.";
            }
        }
    }

    private function auditCanonicalContent(array &$failures, DeterministicRubricEvaluator $evaluator): void
    {
        foreach (DB::table('concepts')->get(['legacy_key', 'content']) as $concept) {
            $content = json_decode($concept->content, true, flags: JSON_THROW_ON_ERROR);
            if (mb_strlen(trim($content['summary'] ?? '')) < 40 || mb_strlen(trim($content['definition'] ?? '')) < 40) {
                $failures[] = "{$concept->legacy_key} needs a substantive definition and summary.";
            }
            foreach (['defines a specific engineering guarantee', 'is a deliberate engineering decision rather than a default tool'] as $placeholder) {
                if (str_contains($content['definition'] ?? '', $placeholder)) {
                    $failures[] = "{$concept->legacy_key} contains a placeholder definition.";
                }
            }
            $questions = $content['guidedQuestions'] ?? [];
            if (count($questions) > 7) {
                $failures[] = "{$concept->legacy_key} contains more than seven guided questions.";
            }
            foreach ($questions as $index => $question) {
                if (trim((string) ($question['question'] ?? '')) === '' || trim((string) ($question['answer'] ?? '')) === '') {
                    $failures[] = "{$concept->legacy_key} guided question ".($index + 1).' is incomplete.';
                }
            }
        }

        $seenQuestions = [];
        $trackPrimaryQuestions = [];
        foreach (Lesson::query()->with('criteria')->whereNull('retired_at')->get() as $lesson) {
            $content = $lesson->learning_content;
            if (! is_array($content)) {
                $failures[] = "{$lesson->legacy_key} has no lesson-owned learning content.";

                continue;
            }
            if ((int) ($content['schemaVersion'] ?? 0) !== 2 || (int) ($content['contentRevision'] ?? 0) !== LessonContentCompiler::CONTENT_REVISION) {
                $failures[] = "{$lesson->legacy_key} does not use documentation schema v2.";
            }
            $questions = $content['quickChecks'] ?? [];
            if (count($questions) !== 4) {
                $failures[] = "{$lesson->legacy_key} must have exactly four quick checks.";
            }
            foreach ($questions as $quickCheck) {
                if (preg_match('/[.!?]$/u', trim((string) ($quickCheck['answer'] ?? ''))) !== 1) {
                    $failures[] = "{$lesson->legacy_key} quick-check answer ends in an incomplete sentence.";
                }
            }
            if (count($content['focusPoints'] ?? []) < 4 || count($content['focusPoints'] ?? []) > 6) {
                $failures[] = "{$lesson->legacy_key} must have four to six focus points.";
            }
            if (count($content['sections'] ?? []) < 5 || count($content['artifacts'] ?? []) < 1 || count($content['deepDives'] ?? []) < 1) {
                $failures[] = "{$lesson->legacy_key} is missing documentation sections, an artifact, or a deep dive.";
            }
            $sectionIds = collect($content['sections'] ?? [])->pluck('id')->filter()->all();
            if (count($sectionIds) !== count(array_unique($sectionIds))) {
                $failures[] = "{$lesson->legacy_key} contains duplicate section IDs.";
            }
            foreach ($content['artifacts'] ?? [] as $artifact) {
                if (trim((string) ($artifact['content'] ?? '')) === '' || count($artifact['walkthrough'] ?? []) < 3 || trim((string) ($artifact['expectedResult'] ?? '')) === '') {
                    $failures[] = "{$lesson->legacy_key} has an incomplete worked artifact.";
                }
            }
            $keywords = array_filter($content['topicKeywords'] ?? [], 'is_string');
            $searchable = mb_strtolower($lesson->title.' '.$lesson->interview_question.' '.collect($questions)->pluck('question')->implode(' '));
            if ($keywords === [] || ! collect($keywords)->contains(fn (string $keyword): bool => str_contains($searchable, mb_strtolower($keyword)))) {
                $failures[] = "{$lesson->legacy_key} learning questions do not cover a declared topic keyword.";
            }
            foreach ($questions as $index => $question) {
                $text = $this->normalizeText((string) ($question['question'] ?? ''));
                if ($text === '') {
                    $failures[] = "{$lesson->legacy_key} guided question ".($index + 1).' is empty.';

                    continue;
                }
                if (isset($seenQuestions[$text])) {
                    $failures[] = "Duplicate guided question in {$seenQuestions[$text]} and {$lesson->legacy_key}.";
                }
                $seenQuestions[$text] = $lesson->legacy_key;
                if ($index === 0) {
                    foreach ($trackPrimaryQuestions[$lesson->track_id] ?? [] as [$otherKey, $otherText]) {
                        if (count(explode(' ', $text)) >= 12 && count(explode(' ', $otherText)) >= 12 && $this->tokenSimilarity($text, $otherText) > 0.92) {
                            $failures[] = "Near-duplicate primary questions in {$otherKey} and {$lesson->legacy_key}.";
                        }
                    }
                    $trackPrimaryQuestions[$lesson->track_id][] = [$lesson->legacy_key, $text];
                }
            }
            $words = str_word_count(strip_tags($lesson->model_answer));
            if ($words < 60 || $words > 240) {
                $failures[] = "{$lesson->legacy_key} compatibility model answer has {$words} words; expected 60-240.";
            }
            if (preg_match('/[.!?]$/u', trim(strip_tags($lesson->model_answer))) !== 1) {
                $failures[] = "{$lesson->legacy_key} compatibility model answer ends in an incomplete sentence.";
            }
        }

        foreach (Lesson::query()->whereNotNull('retired_at')->get() as $lesson) {
            if ((! $lesson->superseded_by_lesson_id && ! FocusedDesign::archiveTrack((string) $lesson->legacy_key))
                || ! trim((string) $lesson->retirement_reason)) {
                $failures[] = "Retired lesson {$lesson->legacy_key} has no successor or rationale.";
            }
        }
    }

    private function normalizeText(string $value): string
    {
        return trim(preg_replace('/[^a-z0-9]+/i', ' ', mb_strtolower($value)) ?? '');
    }

    private function tokenSimilarity(string $left, string $right): float
    {
        $a = array_values(array_unique(explode(' ', $left)));
        $b = array_values(array_unique(explode(' ', $right)));
        $union = array_unique([...$a, ...$b]);

        return $union === [] ? 0.0 : count(array_intersect($a, $b)) / count($union);
    }

    private function auditExactParagraphDuplicates(array &$failures): void
    {
        $seen = [];
        $duplicateExamples = [];
        foreach (DB::table('lessons')->whereNull('retired_at')->get(['id', 'explanation']) as $lesson) {
            foreach (preg_split('/\R{2,}/u', $lesson->explanation) ?: [] as $paragraph) {
                $normalized = preg_replace('/\s+/u', ' ', mb_strtolower(trim($paragraph))) ?? '';
                if (mb_strlen($normalized) < 100) {
                    continue;
                }
                $hash = hash('sha256', $normalized);
                if (isset($seen[$hash]) && $seen[$hash] !== $lesson->id) {
                    $duplicateExamples[] = "{$seen[$hash]} and {$lesson->id}";
                }
                $seen[$hash] = $lesson->id;
            }
        }
        if ($duplicateExamples !== []) {
            $failures[] = 'Found '.count($duplicateExamples).' exact long-paragraph duplicates across lessons: '.implode(', ', array_slice($duplicateExamples, 0, 5)).'.';
        }
    }

    private function auditLinks(array &$failures): void
    {
        foreach (DB::table('content_sources')->get(['source_key', 'url']) as $source) {
            try {
                $response = Http::timeout(15)->retry(2, 250, null, false)->get($source->url);
                if ($response->status() >= 400 && $response->status() !== 403) {
                    $failures[] = "Source link {$source->source_key} returned HTTP {$response->status()}.";
                } elseif ($response->status() === 403) {
                    $this->warn("Source link {$source->source_key} is reachable but blocks automated clients with HTTP 403.");
                }
            } catch (Throwable $exception) {
                $failures[] = "Source link {$source->source_key} failed: {$exception->getMessage()}";
            }
        }
    }

    private function auditPracticeQuestions(array &$failures): void
    {
        $legacyTypes = ['short_answer', 'single_choice', 'multiple_choice', 'artifact_analysis', 'feature_design', 'production_incident'];
        $active = 0;
        $guided = 0;
        $seenPrompts = [];
        $questionCount = 0;
        $practiceLessons = $reviewedPractice = 0;
        foreach (DB::table('lessons')->whereNull('retired_at')->get(['id', 'legacy_key']) as $lesson) {
            $active++;
            $version = (int) DB::table('lesson_questions')->where('lesson_id', $lesson->id)->max('version');
            $definition = GuidedLesson::find($lesson->legacy_key);
            if (! str_starts_with($lesson->legacy_key, 'track-exam:')) {
                $practiceLessons++;
                $reviewedPractice += (int) (($definition['practiceReviewed'] ?? false) && $version === $definition['examVersion']);
            }
            $isExam = $version >= 3;
            if ($isExam !== ($definition !== null)) {
                $failures[] = "{$lesson->legacy_key} has inconsistent guided lesson and exam coverage.";
            } elseif ($isExam) {
                $guided++;
                if ($version !== ($definition['examVersion'] ?? 3)) {
                    $failures[] = "{$lesson->legacy_key} differs from its authored exam version.";
                }
                $exercise = $definition['exercise'] ?? [];
                $hasVerification = match ($exercise['kind'] ?? 'browser-php') {
                    'browser-php' => ! empty($definition['checks']),
                    'fixture' => ! empty($definition['checks']) && ! empty($exercise['fileName'])
                        && ! empty($exercise['requirements']) && ! empty($exercise['runCommand']),
                    'artifact' => ! empty($exercise['label']) && ! empty($exercise['verification']),
                    default => false,
                };
                if (empty($definition['starter']) || empty($definition['solution']) || ! $hasVerification
                    || empty($definition['steps']) || empty($definition['sources'])) {
                    $failures[] = "{$lesson->legacy_key} is missing a guided example, check, walkthrough, or source.";
                }
            }
            $questions = DB::table('lesson_questions')->where('lesson_id', $lesson->id)
                ->where('version', $version)->orderBy('position')->get();
            $questionCount += $questions->count();
            if ($questions->count() < 6 || $questions->count() > 8) {
                $failures[] = "{$lesson->legacy_key} has {$questions->count()} practice questions; expected 6-8.";

                continue;
            }
            $types = $questions->pluck('type')->all();
            $expectedTypes = ['single_choice', 'single_choice', 'single_choice', 'single_choice', 'artifact_analysis', 'short_answer'];
            if ($lesson->legacy_key === 'track-exam:design-patterns-7') {
                array_push($expectedTypes, 'short_answer', 'short_answer');
            }
            if ($isExam && $types !== $expectedTypes) {
                $failures[] = "{$lesson->legacy_key} has an unexpected exam question mix.";
            }
            if (str_starts_with($lesson->legacy_key, 'track-exam:')
                && ($topics = FocusedDesign::TRACKS[substr($lesson->legacy_key, strlen('track-exam:'))] ?? [])) {
                $coverage = collect($definition['questions'])->pluck('coverage')->flatten()->unique()->sort()->values()->all();
                sort($topics);
                if ($coverage !== $topics) {
                    $failures[] = "{$lesson->legacy_key} has incomplete topic coverage.";
                }
            }
            foreach ($isExam ? [] : $legacyTypes as $type) {
                if (! in_array($type, $types, true)) {
                    $failures[] = "{$lesson->legacy_key} is missing {$type}.";
                }
            }
            if ((int) $questions->where('is_required', true)->sum('weight') !== 100) {
                $failures[] = "{$lesson->legacy_key} required question weights do not total 100.";
            }
            foreach ($questions as $question) {
                $artifact = json_decode($question->artifact ?? 'null', true, flags: JSON_THROW_ON_ERROR);
                if (! $isExam && ! trim((string) $question->learning_section_key)) {
                    $failures[] = "Practice question {$question->id} is not mapped to a learning section.";
                }
                if ($isExam) {
                    if (empty($artifact['content']) || ($artifact['kind'] ?? null) === 'engineering-contract') {
                        $failures[] = "Exam question {$question->id} has no concrete artifact.";
                    }
                }
                $prompt = $this->normalizeText($question->prompt);
                if ($prompt === '' || isset($seenPrompts[$prompt])) {
                    $failures[] = "Practice prompt {$question->id} is empty or duplicated.";
                }
                $seenPrompts[$prompt] = $question->id;
                $answer = json_decode($question->answer, true, flags: JSON_THROW_ON_ERROR);
                foreach (['direct', 'reasoning', 'detailed', 'commonMistake'] as $field) {
                    if (trim((string) ($answer[$field] ?? '')) === '') {
                        $failures[] = "Practice question {$question->id} has no {$field}.";
                    }
                }
                $directWords = str_word_count((string) ($answer['direct'] ?? ''));
                if (! $isExam && ($directWords < 30 || $directWords > 90)) {
                    $failures[] = "Practice question {$question->id} direct answer has {$directWords} words; expected 30-90.";
                }
                $options = DB::table('question_options')->where('lesson_question_id', $question->id)->get();
                if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
                    $correct = $options->where('is_correct', true)->count();
                    $expected = $question->type === 'single_choice' ? 1 : 2;
                    if (($isExam ? $options->count() < 3 : $options->count() !== 4) || $correct !== $expected || $options->contains(fn ($option): bool => trim($option->rationale) === '')) {
                        $failures[] = "Practice question {$question->id} has invalid options or rationales.";
                    }
                } elseif (($artifact['kind'] ?? null) === 'php-practice') {
                    if (empty($artifact['checks']) || empty($answer['code']) || (int) $question->weight !== 0
                        || str_starts_with($lesson->legacy_key, 'track-exam:')) {
                        $failures[] = "PHP practice question {$question->id} has an invalid browser check or grade policy.";
                    }
                } else {
                    $rubric = DB::table('question_rubric_criteria')->where('lesson_question_id', $question->id)->get();
                    if ($version >= 5 ? $rubric->isEmpty() || (int) $rubric->sum('weight') !== 100 : $rubric->count() !== 4) {
                        $failures[] = "Written practice question {$question->id} has an invalid rubric.";
                    }
                }
            }
        }
        if (count($seenPrompts) !== $questionCount) {
            $failures[] = 'Practice question prompts must be unique; found '.count($seenPrompts)." unique prompts for {$questionCount} questions.";
        }
        $this->info("Guided lesson and exam coverage: {$guided}/{$active} active lessons.");
        $this->info("Focused practice revisions: {$reviewedPractice}/{$practiceLessons} teaching lessons.");
        if ($this->option('practice-reviewed-complete') && $reviewedPractice !== $practiceLessons) {
            $failures[] = 'Focused practice revision coverage is incomplete.';
        }
        if ($this->option('guided-complete') && $guided !== $active) {
            $failures[] = 'Guided curriculum coverage is incomplete.';
        }
    }

    private function auditEncoding(array &$failures): void
    {
        $markers = '/(?:\x{FFFD}|\x{00C3}|\x{00C2}|\x{00E2}\x{20AC}|\p{Arabic})/u';
        foreach (['lessons' => ['title', 'objective', 'explanation', 'interview_question', 'model_answer'], 'lesson_questions' => ['title', 'prompt', 'context'], 'projects' => ['title', 'description', 'content']] as $table => $fields) {
            foreach (DB::table($table)->get(['id', ...$fields]) as $row) {
                foreach ($fields as $field) {
                    if (preg_match($markers, (string) $row->{$field})) {
                        $failures[] = "Encoding artifact found in {$table}.{$field} for {$row->id}.";
                        break 2;
                    }
                }
            }
        }
    }
}
