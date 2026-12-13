<?php

return [
    'data-warehousing' => [
        'title' => 'Reconcile a daily revenue rebuild',
        'source' => 'Backend Lab / Orders event fixture',
        'constraint' => 'Order 42 has a USD 100 payment and a USD 20 refund. The original payment arrives three times.',
        'failure' => 'Counting receipts as business events inflates revenue and a replay can inflate it again.',
        'code' => 'SELECT currency, SUM(signed_cents) FROM silver_events GROUP BY currency',
        'verification' => 'Run the four receipts twice. Expect two unique events, one USD group and 8000 cents on both runs.',
    ],
    'php-fundamentals-0' => [
        'title' => 'Skip an optional PHP argument in the assessment HTTP client',
        'source' => 'Interview Website · platform/api/app/Infrastructure/AI/OpenAIAnswerEvaluator.php',
        'constraint' => 'The caller supplies retry count and delay, then explicitly asks the HTTP client to return the final HTTP failure response.',
        'failure' => 'A test that triggers only the success case does not verify how a final HTTP error is handled.',
        'code' => <<<'PHP'
->retry(2, 300, throw: false)
PHP,
        'verification' => 'Use a controlled HTTP fake that consistently returns a server error. Assert the application receives and handles the failed response after the configured attempts.',
    ],
    'oop-solid-1' => [
        'title' => 'Represent a finished evaluation as a stable value',
        'source' => 'Interview Website · platform/api/app/Domain/Assessment/EvaluationResult.php',
        'constraint' => 'A job works with a consistent set of marks, evidence, strengths and gaps before recording its result.',
        'failure' => 'Letting downstream code independently mutate the overall mark after the criterion results are computed makes the evaluation inconsistent.',
        'code' => <<<'PHP'
final readonly class EvaluationResult
{
    // The constructor initializes the score, criteria and supporting evidence.
}
PHP,
        'verification' => 'Construct a result for a known rubric, assert its initialized values, and verify that an attempted reassignment of overallScore raises an error.',
    ],
    'design-patterns-7' => [
        'title' => 'Centralize the choice of assessment implementation',
        'source' => 'Interview Website · platform/api/app/Infrastructure/AI/AnswerEvaluatorFactory.php',
        'constraint' => 'Configure one of two evaluator implementations without spreading provider selection across controllers.',
        'failure' => 'If separate call sites interpret a missing driver differently, development and production can grade through different pathways unexpectedly.',
        'code' => <<<'PHP'
return match ($driver ?? config('assessment.driver')) {
    'openai' => app(OpenAIAnswerEvaluator::class),
    'deterministic' => app(DeterministicRubricEvaluator::class),
    default => throw new InvalidArgumentException('Unsupported assessment driver.'),
};
PHP,
        'verification' => 'Resolve each supported driver in a test, assert it implements AnswerEvaluator, and verify an invalid name fails explicitly. Keep callers depending on the shared interface.',
    ],
    'laravel-queues' => [
        'title' => 'Persist a practice answer before grading it asynchronously',
        'source' => 'Interview Website · platform/api/app/Http/Controllers/PracticeController.php and app/Jobs/EvaluatePracticeResponse.php',
        'constraint' => 'A queue worker can only grade an answer that has been stored. A retried submission should not enqueue independent grading for the same response.',
        'failure' => 'Dispatching before the transaction finishes can let a worker look for a response row that is not yet visible.',
        'code' => <<<'PHP'
if (($record->feedback['state'] ?? null) === 'pending') {
    EvaluatePracticeResponse::dispatch($record->id);
}
PHP,
        'verification' => 'Use a queue fake to verify that the job carries the persisted response ID, then handle a test job twice. The first settles that response and the second leaves the existing result intact.',
    ],
    'data-structures-big-o-23' => [
        'title' => 'Detect duplicate lesson keys while reading a catalog',
        'source' => 'Interview Website · platform/api/app/Domain/Curriculum/Catalog/CurriculumCatalog.php',
        'constraint' => 'Each lesson key must have one definition. A duplicate must be rejected before the catalog publishes.',
        'failure' => 'Assigning a second definition to the same key without checking silently overwrites the first.',
        'code' => <<<'PHP'
if (isset($lessons[$key])) {
    throw new RuntimeException("Duplicate canonical lesson {$key}.");
}
$lessons[$key] = $lesson;
PHP,
        'verification' => 'Build a fixture with a repeated key in two different manifests. Check validation fails on the duplicate key, then change the key and confirm both lessons are present.',
    ],
    'solid-principles' => [
        'title' => 'Swap assessment providers without changing the interview workflow',
        'source' => 'Interview Website · platform/api/app/Domain/Assessment/AnswerEvaluator.php and app/Infrastructure/AI/AnswerEvaluatorFactory.php',
        'constraint' => 'The interview submission workflow must accept a local evaluator and an optional external evaluator through the same contract.',
        'failure' => 'If a controller directly constructs one provider, local tests and offline installations are coupled to that provider.',
        'code' => <<<'PHP'
interface AnswerEvaluator
{
    public function evaluate(Lesson $lesson, string $answer): EvaluationResult;
}
PHP,
        'verification' => 'Resolve the configured evaluator in each environment. In tests, supply a deterministic implementation and assert the caller receives a valid EvaluationResult without making a network request.',
    ],
    'laravel-authorization' => [
        'title' => 'Protect a learner’s saved exam attempt',
        'source' => 'Interview Website · platform/api/app/Http/Controllers/PracticeController.php',
        'constraint' => 'An attempt ID identifies a saved record. Review and mutation require the same signed-in owner.',
        'failure' => 'A handler that loads by ID without checking ownership can return another learner’s responses.',
        'code' => <<<'PHP'
private function authorizeAttempt(Request $request, PracticeAttempt $attempt): void
{
    abort_unless($attempt->user_id === $request->user()->id, 404);
}
PHP,
        'verification' => 'Create two learners and start an attempt for the first. Load it as the owner, then assert that the other learner gets 404 and cannot change either the score or the response.',
    ],
    'laravel-artisan' => [
        'title' => 'Preview curriculum changes before writing records',
        'source' => 'Interview Website · platform/api/app/Console/Commands/PublishCanonicalCurriculum.php',
        'constraint' => 'The publisher needs an operator-visible preview and a distinct failure exit code when source data is invalid.',
        'failure' => 'A preview that uses a different selection path can underreport changes. Returning success for invalid input can let deployment continue.',
        'code' => <<<'PHP'
protected $signature = 'curriculum:publish {--dry-run : Validate and report changes without writing them}';

$result = $publisher->publish((bool) $this->option('dry-run'));
PHP,
        'verification' => 'Run the same catalog in preview and publish modes against a fixture. Compare reported changes, assert preview created no revisions, and confirm a follow-up preview reports zero changes.',
    ],
    'laravel-routing' => [
        'title' => 'Keep old lesson URLs working after a catalog move',
        'source' => 'Interview Website · platform/api/app/Http/Controllers/CurriculumController.php and tests/Feature/CurriculumLearningPathTest.php',
        'constraint' => 'A moved lesson must preserve its ID and saved practice history while the URL changes.',
        'failure' => 'Resolving by the new track alone gives old bookmarks a 404. Resolving every slug globally would accept unrelated track paths.',
        'code' => <<<'PHP'
Route::get('/tracks/{trackSlug}/lessons/{lessonSlug}', [CurriculumController::class, 'lessonBySlug']);
PHP,
        'verification' => 'Request the original Laravel validation lesson path and its new path, then compare IDs and the canonical URL. Request the same lesson slug under an unrelated track and expect 404.',
    ],
    'apis-4' => [
        'title' => 'Keep the response contract for catalog navigation',
        'source' => 'Interview Website · platform/api/app/Http/Controllers/CurriculumController.php and platform/web/src/features/curriculum/CatalogPage.tsx',
        'constraint' => 'The client uses the track slug to build lesson links. A richer catalog response needs to preserve that identifier.',
        'failure' => 'Renaming a field or dropping an empty lessons list can still produce HTTP 200 while navigation breaks.',
        'code' => <<<'PHP'
$tracks->map(fn (Track $track) => $this->trackPayload($track, $completed));
PHP,
        'verification' => 'Use a real authenticated catalog response in a fixture CI run. Require each item to have a string slug and array lessons, then confirm a missing slug fails the schema check.',
    ],
    'database-performance-5' => [
        'title' => 'Find the latest practice set without reading every answer',
        'source' => 'Interview Website · platform/api/app/Http/Controllers/PracticeController.php and database/migrations/2026_12_01_000500_version_practice_questions.php',
        'constraint' => 'Question versions must stay available to saved attempts while new learners can open the latest version quickly.',
        'failure' => 'Loading every question from every version to find the latest wastes work and can accidentally mix answers from different versions.',
        'code' => <<<'PHP'
return (int) LessonQuestion::where('lesson_id', $lessonId)->max('version');
PHP,
        'verification' => 'Use a fixture with many lessons and retained versions. Inspect the plan for the lesson-scoped maximum, verify indexes start with lesson_id and version where relevant, and confirm an older attempt still resolves its own version.',
    ],
];
