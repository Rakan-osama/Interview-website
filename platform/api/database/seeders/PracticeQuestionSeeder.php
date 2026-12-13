<?php

namespace Database\Seeders;

use App\Domain\Curriculum\GuidedLesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PracticeQuestionSeeder extends Seeder
{
    private const VERSION = 2;

    public function run(): void
    {
        DB::transaction(function (): void {
            $trackTitles = DB::table('tracks')->pluck('title', 'id');
            DB::table('lessons')->whereNull('retired_at')->orderBy('id')->get()->each(function (object $lesson) use ($trackTitles): void {
                $criteria = DB::table('rubric_criteria')->where('lesson_id', $lesson->id)->orderBy('position')->get();
                $guidedLesson = GuidedLesson::find($lesson->legacy_key);
                $exam = $guidedLesson['questions'] ?? null;
                $version = $exam ? ($guidedLesson['examVersion'] ?? 3) : self::VERSION;
                if (DB::table('lesson_questions')->where('lesson_id', $lesson->id)->where('version', $version)->exists()) {
                    return;
                }
                $questions = $exam ?? $this->questions($lesson, $criteria->all(), (string) $trackTitles[$lesson->track_id]);
                foreach ($questions as $position => $question) {
                    $existing = DB::table('lesson_questions')->where('lesson_id', $lesson->id)
                        ->where('version', $version)->where('slug', $question['slug'] ?? 'exam-'.($position + 1))->first();
                    $questionId = $existing?->id ?? (string) Str::ulid();
                    DB::table('lesson_questions')->updateOrInsert(
                        ['lesson_id' => $lesson->id, 'version' => $version, 'slug' => $question['slug'] ?? 'exam-'.($position + 1)],
                        [
                            'id' => $questionId,
                            'type' => $question['type'], 'difficulty' => $question['difficulty'] ?? 'applied',
                            'title' => $question['title'] ?? match ($position) {
                                3 => 'Predict the behavior',
                                4 => 'Diagnose and fix',
                                5 => 'Prove the fix',
                                default => 'Apply the concept',
                            }, 'prompt' => $question['prompt'],
                            'context' => $question['context'] ?? null,
                            'learning_section_key' => $question['learningSectionKey'] ?? null,
                            'artifact' => isset($question['artifact']) ? json_encode($question['artifact'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) : null,
                            'answer' => json_encode($question['answer'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                            'is_required' => true,
                            'weight' => $version >= 5 ? $question['weight'] : ($exam ? ($position < 4 ? 25 : 0) : ($position < 4 ? 17 : 16)),
                            'position' => $position,
                            'created_at' => $existing?->created_at ?? now(), 'updated_at' => now(),
                        ],
                    );
                    DB::table('question_options')->where('lesson_question_id', $questionId)->delete();
                    foreach ($question['options'] ?? [] as $optionPosition => $option) {
                        DB::table('question_options')->insert([
                            'id' => (string) Str::ulid(), 'lesson_question_id' => $questionId,
                            'option_key' => $exam ? Str::lower(Str::random(8)) : chr(65 + $optionPosition),
                            'text' => $option['text'],
                            'is_correct' => $option['correct'], 'rationale' => $option['rationale'],
                            'position' => $optionPosition, 'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                    DB::table('question_rubric_criteria')->where('lesson_question_id', $questionId)->delete();
                    foreach ($question['rubric'] ?? $this->rubric($lesson, $criteria->all(), $question['type']) as $criterionPosition => $criterion) {
                        DB::table('question_rubric_criteria')->insert([
                            'id' => (string) Str::ulid(), 'lesson_question_id' => $questionId,
                            'label' => $criterion['label'], 'description' => $criterion['description'],
                            'evidence_terms' => json_encode($criterion['terms'] ?? [], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                            'weight' => $criterion['weight'] ?? 25, 'position' => $criterionPosition,
                            'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                }
            });
            $rows = [];
            $questions = DB::table('lesson_questions as q')->join('lessons as l','l.id','q.lesson_id')
                ->leftJoin('question_profiles as p','q.id','p.lesson_question_id')
                ->whereNull('p.lesson_question_id')->whereNull('l.retired_at')
                ->whereRaw('q.version = (select max(v.version) from lesson_questions v where v.lesson_id=q.lesson_id)')
                ->get(['q.id','l.legacy_key','q.position','q.slug','q.type']);
            foreach ($questions as $q) {
                $source = GuidedLesson::find($q->legacy_key)['questions'][$q->position] ?? [];
                $profile = $source['profile'] ?? [];
                $rows[] = [
                    'lesson_question_id' => $q->id,
                    'family' => $q->legacy_key.'/'.($profile['family'] ?? $q->slug),
                    'variant' => $q->slug,
                    'competency' => $profile['competency'] ?? $q->legacy_key,
                    'approach' => $profile['approach'] ?? match ($q->type) {
                        'artifact_analysis' => 'implementation', 'single_choice' => 'comparison', default => 'explanation',
                    },
                    'evidence' => json_encode($profile['evidence'] ?? [], JSON_THROW_ON_ERROR),
                ];
            }
            foreach (array_chunk($rows, 100) as $batch) {
                DB::table('question_profiles')->insert($batch);
            }
        });
    }

    private function questions(object $lesson, array $criteria, string $trackTitle): array
    {
        $title = trim($lesson->title);
        $topic = "{$title} in {$trackTitle}";
        $definition = trim($lesson->plain_explanation ?: $lesson->explanation);
        $model = trim($lesson->model_answer);
        $short = Str::words($model, 75, '');
        $scenario = trim($lesson->practical_example ?: "A team must apply {$title} to a user-facing production feature with measurable correctness and reliability constraints.");
        $pitfall = trim($lesson->pitfall ?: $lesson->common_mistake ?: "The team applies {$title} without verifying its assumptions or failure behavior.");
        $criterionLabels = collect($criteria)->pluck('label')->filter()->values();
        $correctA = $criterionLabels->get(0, 'State the protected invariant and authoritative owner.');
        $correctB = $criterionLabels->get(1, 'Explain failure behavior and verification evidence.');
        $artifact = trim((string) $lesson->code);
        $artifactKind = $artifact !== '' ? 'code' : 'engineering-contract';
        if ($artifact === '') {
            $artifact = "Topic: {$title}\nInput: untrusted or changing production state\nDecision: apply the mechanism\nOutput: success\nFailure handling: not specified\nVerification: not specified";
        }

        return [
            [
                'slug' => 'explain-the-core-guarantee', 'learningSectionKey' => 'core-idea', 'type' => 'short_answer', 'difficulty' => 'foundation',
                'title' => "Core guarantee of {$title}",
                'prompt' => "In a few sentences, explain {$topic}, the guarantee it provides, and one condition that must be true for that guarantee to hold.",
                'answer' => $this->answer($short, "A strong answer connects the definition to an observable guarantee and names an assumption instead of repeating the topic label.", $model, $pitfall),
            ],
            [
                'slug' => 'choose-the-sound-decision', 'learningSectionKey' => 'core-idea', 'type' => 'single_choice', 'difficulty' => 'foundation',
                'title' => "Choose the sound {$title} decision",
                'prompt' => "Which answer best demonstrates production-ready understanding of {$topic}?",
                'options' => [
                    ['text' => Str::words($short, 48, ''), 'correct' => true, 'rationale' => 'It states the mechanism and ties it to a concrete engineering guarantee.'],
                    ['text' => "Use {$title} because mature systems use it, without documenting constraints.", 'correct' => false, 'rationale' => 'Popularity does not prove that a mechanism protects this system’s invariant.'],
                    ['text' => "Add {$title} everywhere now so future scale is automatically handled.", 'correct' => false, 'rationale' => 'Unmeasured future needs do not justify complexity or establish correct failure behavior.'],
                    ['text' => "Treat {$title} as an implementation detail that requires no tests or operational signals.", 'correct' => false, 'rationale' => 'Production behavior must be verified through tests and observable evidence.'],
                ],
                'answer' => $this->answer(Str::words($short, 60, ''), 'The correct option is the only one that connects the mechanism, constraint, and verifiable outcome.', $model, $pitfall),
            ],
            [
                'slug' => 'select-production-evidence', 'learningSectionKey' => 'how-it-works', 'type' => 'multiple_choice', 'difficulty' => 'applied',
                'title' => "Evidence for a strong {$title} decision",
                'prompt' => "For {$topic}, select every action that makes the implementation defensible in production.",
                'options' => [
                    ['text' => $correctA, 'correct' => true, 'rationale' => 'This is required evidence from the lesson rubric.'],
                    ['text' => $correctB, 'correct' => true, 'rationale' => 'This connects the decision to failure handling and verification.'],
                    ['text' => 'Hide partial failures so the happy-path metric remains green.', 'correct' => false, 'rationale' => 'Hidden failures prevent diagnosis and can leave authoritative state inconsistent.'],
                    ['text' => 'Copy another system’s architecture without checking workload or ownership constraints.', 'correct' => false, 'rationale' => 'Architecture is valid only against the local requirements, workload, and recovery model.'],
                ],
                'answer' => $this->answer("Select A and B: {$correctA} {$correctB}", 'Both correct choices are observable engineering evidence; the distractors suppress evidence or ignore local constraints.', $model, $pitfall),
            ],
            [
                'slug' => 'analyze-the-artifact', 'learningSectionKey' => 'worked-example', 'type' => 'artifact_analysis', 'difficulty' => 'applied',
                'title' => "Analyze a {$title} artifact",
                'prompt' => "Review this {$topic} artifact. Identify the protected invariant, one concrete defect or missing guarantee, and the smallest change plus test that would verify the correction.",
                'context' => "Treat this as a focused code or design review, not a request to rewrite the whole system.",
                'artifact' => ['kind' => $artifactKind, 'language' => $artifactKind === 'code' ? 'text' : 'plain-text', 'content' => $artifact],
                'answer' => $this->answer("The review should identify the {$title} boundary, connect the named risk to {$pitfall}, and propose a focused correction with an observable regression test.", 'Finding a suspicious line is insufficient: the answer must explain the violated guarantee and how a test proves the fix.', $model, $pitfall),
            ],
            [
                'slug' => 'design-the-feature-boundary', 'learningSectionKey' => 'production-use', 'type' => 'feature_design', 'difficulty' => 'production',
                'title' => "Design a feature with {$title}",
                'prompt' => "Design the part of this feature governed by {$topic}. State functional and quality requirements, invariants, authoritative state, data flow, failure handling, trade-offs, and verification.",
                'context' => $scenario,
                'answer' => $this->answer(Str::words($model, 90, ''), 'A complete design starts from constraints, protects an invariant at one owner, and makes failure and verification explicit.', $model, $pitfall),
            ],
            [
                'slug' => 'respond-to-the-production-incident', 'learningSectionKey' => 'production-use', 'type' => 'production_incident', 'difficulty' => 'staff',
                'title' => "Production incident: {$title}",
                'prompt' => "A {$topic} failure is now affecting users. Explain immediate mitigation, evidence-driven diagnosis, safe recovery, reconciliation, monitoring, and the follow-up change that prevents recurrence.",
                'context' => $pitfall,
                'answer' => $this->answer("Protect users first, preserve evidence, verify the authoritative state, contain the failure, and recover only through operations that are safe to repeat. Reconcile partial outcomes, monitor the lesson’s success signal, then add a regression test and runbook improvement.", 'Incident handling separates mitigation from root-cause analysis and requires proof that state and service health actually recovered.', $model, $pitfall),
            ],
        ];
    }

    private function answer(string $direct, string $reason, string $detailed, string $mistake): array
    {
        if (str_word_count($direct) < 30) {
            $direct .= ' '.$reason.' Connect the decision to an observable result, name the condition it depends on, and state how a focused test would verify it.';
        }

        return [
            'direct' => Str::words($direct, 80, ''),
            'reasoning' => Str::words($reason, 80, ''),
            'detailed' => $detailed,
            'commonMistake' => Str::words($mistake, 90, ''),
        ];
    }

    private function rubric(object $lesson, array $criteria, string $type): array
    {
        if (in_array($type, ['single_choice', 'multiple_choice'], true)) {
            return [];
        }
        $fallbacks = [
            ['label' => 'Mechanism', 'description' => "Explain how {$lesson->title} produces its result.", 'terms' => [$lesson->title]],
            ['label' => 'Invariant', 'description' => 'Name the guarantee, constraint, or authoritative state.', 'terms' => ['invariant', 'constraint', 'authoritative', 'guarantee']],
            ['label' => 'Failure handling', 'description' => 'Address a realistic failure and safe recovery.', 'terms' => ['failure', 'recover', 'retry', 'rollback', 'reconcile']],
            ['label' => 'Verification', 'description' => 'Provide an observable test, metric, log, or state transition.', 'terms' => ['test', 'metric', 'monitor', 'verify', 'observable']],
        ];
        return collect($fallbacks)->map(function (array $fallback, int $index) use ($criteria): array {
            $source = $criteria[$index] ?? null;
            if (! $source) return $fallback;
            $terms = json_decode($source->terms ?: '[]', true) ?: $fallback['terms'];
            return ['label' => $source->label, 'description' => $source->description ?: $fallback['description'], 'terms' => $terms];
        })->all();
    }
}
