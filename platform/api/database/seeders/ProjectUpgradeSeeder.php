<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class ProjectUpgradeSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = DB::table('lessons')->whereNull('retired_at')->get(['id', 'slug', 'title', 'objective']);
        foreach (DB::table('projects')->get() as $project) {
            $existing = json_decode($project->content, true) ?: [];
            $objective = $existing['objective'] ?? $project->description;
            $tokens = collect(preg_split('/[^a-z0-9]+/i', mb_strtolower($project->title.' '.$project->description)) ?: [])
                ->filter(fn (string $token): bool => mb_strlen($token) > 4)->unique();
            $linked = $lessons->map(function (object $lesson) use ($tokens): array {
                $haystack = mb_strtolower($lesson->title.' '.$lesson->objective);
                return ['id' => $lesson->id, 'slug' => $lesson->slug, 'title' => $lesson->title,
                    'score' => $tokens->filter(fn (string $token): bool => str_contains($haystack, $token))->count()];
            })->sortByDesc('score')->take(6)->values()->map(fn (array $lesson): array => array_diff_key($lesson, ['score' => true]))->all();

            $content = [
                'scenario' => "You own {$project->title} from requirements through a controlled production release. The system must remain correct under concurrency, dependency failure, repeated requests, and operational recovery.",
                'objective' => $objective,
                'requirements' => [
                    'Write functional requirements, quality attributes, constraints, assumptions, and explicit non-goals.',
                    'Define invariants, authoritative state, ownership boundaries, and idempotency policy before implementation.',
                    'Implement the main path plus one realistic partial-failure and recovery path.',
                    'Keep security, privacy, accessibility, cost, and operational support in the design review.',
                ],
                'invariants' => [
                    'A committed business effect is represented once even when a request or message is repeated.',
                    'Unauthorized actors cannot read or change protected state across the project boundary.',
                    'Recovery preserves or reconciles authoritative data instead of hiding inconsistent outcomes.',
                ],
                'milestones' => [
                    ['title' => 'Problem definition', 'deliverable' => 'Requirements, sequence or state model, risk list, and architecture decision record.'],
                    ['title' => 'Correct implementation', 'deliverable' => 'Small vertical slice with validation, persistence, tests, and documented API or interface contract.'],
                    ['title' => 'Production readiness', 'deliverable' => 'Security review, telemetry, load evidence, deployment plan, feature controls, and rollback or forward-recovery strategy.'],
                    ['title' => 'Failure exercise', 'deliverable' => 'Injected failure, incident timeline, reconciliation evidence, postmortem, and permanent regression test.'],
                ],
                'architectureDecisions' => ['System boundary and ownership', 'Data model and consistency guarantee', 'Synchronous versus asynchronous work', 'Failure containment and recovery', 'Deployment and compatibility strategy'],
                'acceptanceTests' => ['Happy path and exact boundary values', 'Concurrent or repeated operation', 'Unauthorized and malformed input', 'Dependency timeout or unknown outcome', 'Recovery and reconciliation', 'Operational signal proves success'],
                'securityReview' => ['Threat model trust boundaries and assets.', 'Apply least privilege and deny-by-default authorization.', 'Protect secrets and sensitive data through their full lifecycle.', 'Test abuse cases and preserve audit evidence without leaking credentials.'],
                'observabilityPlan' => ['Define user-centered success and failure indicators.', 'Propagate correlation identifiers across boundaries.', 'Alert on actionable symptoms with an owner and runbook.', 'Record enough evidence to reconcile partial outcomes.'],
                'failureInjection' => 'Interrupt the most important dependency after the request is accepted but before the caller receives a result. Prove whether the outcome is failed, successful, or unknown, then recover without duplicating the business effect.',
                'recoveryExercise' => 'Run the documented mitigation and reconciliation procedure from a clean copy of production-like state, record time to detection and recovery, and convert every manual discovery into a test or runbook check.',
                'scaleEvolution' => ['Measure the first bottleneck before changing architecture.', 'Introduce bounded concurrency and backpressure before adding replicas.', 'Separate read scaling, write coordination, storage growth, and regional failure decisions.', 'Record the workload threshold that justifies each new component.'],
                'deliverables' => ['Architecture and security decision record', 'Working vertical slice', 'Automated correctness and failure tests', 'Operational dashboard and alerts', 'Deployment, recovery, and failure-exercise runbook'],
                'reviewQuestions' => ['Which state is authoritative?', 'Which operation may be repeated safely?', 'How are partial outcomes detected and reconciled?', 'Which constraint justifies each component?', 'Which signal proves user-visible recovery?', 'What evidence would make you revisit the design?'],
                'linkedLessons' => $linked,
                'referenceStack' => ['HTTP API or event-driven boundary', 'Relational database', 'Optional queue/cache only when justified', 'Containerized local environment', 'Automated test and delivery pipeline'],
                'solutionGuide' => [
                    'designRationale' => 'Start with a modular boundary and one authoritative transactional store. Add asynchronous work, caching, or service separation only for a measured constraint and retain explicit reconciliation.',
                    'representativeCode' => "begin transaction\n  claim stable operation identity\n  validate authority and current state\n  apply invariant-preserving transition\n  record outbox and audit evidence\ncommit\nperform remote work outside locks\nreconcile unknown outcomes by the same identity",
                    'failureAnalysis' => 'Treat timeouts as unknown when the remote side may have committed. Retry only with stable identity, quarantine poison work, preserve evidence, and make repair idempotent.',
                    'runbook' => ['Confirm user impact and stop amplification.', 'Preserve evidence and identify authoritative state.', 'Mitigate with the smallest reversible control.', 'Reconcile partial outcomes.', 'Verify recovery with user-centered signals.', 'Create permanent tests and follow-up owners.'],
                ],
            ];
            DB::table('projects')->where('id', $project->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'updated_at' => now()]);
        }
    }
}
