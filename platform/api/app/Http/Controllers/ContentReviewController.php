<?php

namespace App\Http\Controllers;

use App\Domain\Curriculum\ContentFingerprint;
use App\Models\ContentReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class ContentReviewController extends Controller
{
    private const RESOURCE_TABLES = [
        'lesson' => 'lessons', 'concept' => 'concepts', 'guide' => 'feature_guides',
        'project' => 'projects', 'resource' => 'resources',
    ];

    public function audit(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);
        $latest = DB::table('lesson_questions')->selectRaw('lesson_id, MAX(version) as v')->groupBy('lesson_id');
        $active = DB::table('lesson_questions as q')
            ->joinSub($latest, 'latest', fn ($join) => $join->on('latest.lesson_id', 'q.lesson_id')->on('latest.v', 'q.version'))
            ->join('lessons as l', 'l.id', 'q.lesson_id')->whereNull('l.retired_at')
            ->leftJoin('question_profiles as profile', 'profile.lesson_question_id', 'q.id')
            ->select('l.id', 'l.title', 'q.version', 'q.answer', 'profile.family', 'profile.review_status')->get();
        $families = $active->whereNotNull('family')->countBy('family');
        $pending = $active->filter(function ($row) {
                $answer = json_decode($row->answer, true);
                return $answer['direct'] === $answer['reasoning'] && $answer['direct'] === $answer['detailed'];
            });
        $reviewCounts = ContentReview::query()->get()->countBy(fn ($review) => ContentFingerprint::reviewStatus($review->resource_type, $review->resource_id));
        $sourceCounts = DB::table('lessons')
            ->leftJoin('content_source_links', function ($join): void {
                $join->on('content_source_links.resource_id', '=', 'lessons.id')->where('content_source_links.resource_type', 'lesson');
            })->whereNull('lessons.retired_at')->select('lessons.id', 'lessons.content_depth', DB::raw('COUNT(content_source_links.content_source_id) AS source_count'))->groupBy('lessons.id', 'lessons.content_depth');
        $lessonsWithTooFewSources = DB::query()->fromSub($sourceCounts, 'lesson_source_counts')
            ->where(fn ($query) => $query->where(fn ($full) => $full->where('content_depth', 'full')->where('source_count', '<', 2))
                ->orWhere(fn ($brief) => $brief->where('content_depth', 'brief')->where('source_count', '<', 1)))->count();

        return response()->json(['data' => [
            'counts' => [
                'tracks' => DB::table('lessons')->whereNull('retired_at')->distinct()->count('track_id'), 'lessons' => DB::table('lessons')->whereNull('retired_at')->count(),
                'retiredLessons' => DB::table('lessons')->whereNotNull('retired_at')->count(),
                'concepts' => DB::table('concepts')->count(), 'competencies' => DB::table('competencies')->count(),
                'guides' => DB::table('feature_guides')->count(), 'resources' => DB::table('resources')->count(),
                'projects' => DB::table('projects')->count(),
                'Current questions' => $active->count(),
                'Questions awaiting review' => $active->where('review_status', '!=', 'reviewed')->count(),
                'Families with variants' => $families->filter(fn ($count) => $count > 1)->count(),
                'Questions with follow-ups' => $active->filter(fn ($row) => filled(json_decode($row->answer, true)['followUp'] ?? null))->count(),
            ],
            'schemaV3Concepts' => DB::table('concepts')->where('content', 'like', '%"schemaVersion":3%')->count(),
            'questionReview' => $pending->groupBy('id')->map(fn ($set) => [
                'id' => $set->first()->id, 'title' => $set->first()->title,
                'version' => $set->first()->version, 'count' => $set->count(),
            ])->sortByDesc('count')->values(),
            'issues' => [
                'identicalQuestionAnswerFields' => $pending->count(),
                'placeholderPseudocode' => DB::table('concepts')->where('content', 'like', '%Decision pseudocode%')->count(),
                'genericMechanismProse' => DB::table('lessons')->where('explanation', 'like', '%authoritative state change%')->count(),
                'lessonsWithFewerThanTwoSources' => $lessonsWithTooFewSources,
                'lessonsWithoutOwnedContent' => DB::table('lessons')->whereNull('retired_at')->whereNull('learning_content')->count(),
                'retiredLessonsWithoutSuccessor' => DB::table('lessons')->whereNotNull('retired_at')->where(function ($query): void {
                    $query->where(fn ($unmapped) => $unmapped->whereNull('superseded_by_lesson_id')
                        ->whereNotIn('legacy_key', array_keys(array_filter(\App\Domain\Curriculum\FocusedDesign::retirements(), fn ($target) => $target === null))))
                        ->orWhereNull('retirement_reason');
                })->count(),
                'claimsWithoutSources' => DB::table('concept_claims')->leftJoin('concept_claim_source', 'concept_claim_source.concept_claim_id', '=', 'concept_claims.id')->whereNull('concept_claim_source.concept_claim_id')->count(),
                'duplicateVisualFingerprints' => DB::table('lesson_visuals')->whereNotNull('fingerprint')->groupBy('fingerprint')->havingRaw('COUNT(*) > 1')->count(),
            ],
            'reviews' => $reviewCounts,
            'reviewPolicy' => 'Automated verification checks structure and evidence. A human editor must set editorial_reviewed after reading the technical claims and source locators.',
        ]]);
    }

    public function update(Request $request, string $type, string $id): JsonResponse
    {
        $this->authorizeAdmin($request);
        abort_unless(isset(self::RESOURCE_TABLES[$type]), 404);
        abort_unless(DB::table(self::RESOURCE_TABLES[$type])->where('id', $id)->exists(), 404);
        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'automated_verified', 'editorial_reviewed', 'needs_update'])],
            'notes' => ['nullable', 'string', 'max:4000'],
        ]);
        $review = ContentReview::query()->firstOrNew(['resource_type' => $type, 'resource_id' => $id]);
        $review->fill([
            'status' => $validated['status'], 'notes' => $validated['notes'] ?? null,
            'reviewer_id' => $request->user()->id, 'content_hash' => $this->contentHash($type, $id), 'reviewed_at' => now(),
        ])->save();

        return response()->json(['data' => $review->fresh()]);
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->role === 'admin', 403);
    }

    private function contentHash(string $type, string $id): string
    {
        return ContentFingerprint::for($type, $id);
    }
}
