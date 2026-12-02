<?php

namespace App\Application\ContentManagement;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;

final class UpdateLesson
{
    public function handle(User $actor, Lesson $lesson, array $data, ?string $requestId): Lesson
    {
        return DB::transaction(function () use ($actor, $lesson, $data, $requestId): Lesson {
            $locked = Lesson::query()->lockForUpdate()->findOrFail($lesson->id);
            if ((int) data_get($locked->learning_content, 'contentRevision', 0) >= 4) {
                throw new HttpResponseException(response()->json([
                    'message' => 'This lesson is repository-owned. Edit its canonical curriculum file, validate it, and publish the catalog.',
                ], 409));
            }
            if ($locked->version !== $data['version']) {
                throw new HttpResponseException(response()->json([
                    'message' => 'The lesson changed after you loaded it.',
                    'current_version' => $locked->version,
                ], 409));
            }
            DB::table('content_revisions')->insert([
                'id' => (string) str()->ulid(), 'actor_id' => $actor->id, 'resource_type' => 'lesson',
                'resource_id' => $locked->id, 'version' => $locked->version,
                'snapshot' => json_encode($locked->load('criteria')->toArray(), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $criteria = $data['criteria'];
            unset($data['criteria'], $data['version']);
            $retired = (bool) ($data['retired'] ?? false);
            unset($data['retired']);
            if ($retired && (empty($data['superseded_by_lesson_id']) || empty($data['retirement_reason']))) {
                throw new HttpResponseException(response()->json([
                    'message' => 'A retired lesson requires an evidence-backed successor and rationale.',
                ], 422));
            }
            if ($retired && $data['superseded_by_lesson_id'] === $locked->id) {
                throw new HttpResponseException(response()->json(['message' => 'A lesson cannot supersede itself.'], 422));
            }
            $data['retired_at'] = $retired ? ($locked->retired_at ?? now()) : null;
            if (! $retired) {
                $data['superseded_by_lesson_id'] = null;
                $data['retirement_reason'] = null;
            }
            $locked->fill($data + ['version' => $locked->version + 1])->save();
            $locked->criteria()->delete();
            $conceptId = DB::table('concept_lesson')->where('lesson_id', $locked->id)->orderBy('concept_id')->value('concept_id');
            if ($conceptId) {
                DB::table('concept_claims')->where('concept_id', $conceptId)->where('claim_key', 'like', 'lesson-'.$locked->id.'-%')->delete();
            }
            foreach ($criteria as $position => $criterion) {
                $created = $locked->criteria()->create($criterion + ['position' => $position]);
                if (! $conceptId) {
                    continue;
                }
                $claimId = (string) str()->ulid();
                DB::table('concept_claims')->insert([
                    'id' => $claimId, 'concept_id' => $conceptId,
                    'claim_key' => 'lesson-'.$locked->id.'-'.$position,
                    'statement' => $criterion['description'],
                    'evidence_groups' => json_encode($criterion['evidence_groups'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'position' => $position, 'created_at' => now(), 'updated_at' => now(),
                ]);
                DB::table('rubric_criterion_claim')->insert([
                    'rubric_criterion_id' => $created->id,
                    'concept_claim_id' => $claimId,
                ]);
            }
            DB::table('admin_audit_logs')->insert([
                'id' => (string) str()->ulid(), 'actor_id' => $actor->id, 'action' => 'lesson.updated',
                'resource_type' => 'lesson', 'resource_id' => $locked->id,
                'metadata' => json_encode(['version' => $locked->version]), 'request_id' => $requestId,
                'created_at' => now(), 'updated_at' => now(),
            ]);

            return $locked->load('criteria');
        });
    }
}
