<?php

namespace Database\Seeders;

use App\Domain\Curriculum\CanonicalContentFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class DocumentationCurriculumSeeder extends Seeder
{
    private const SNAPSHOT_ACTION = 'curriculum.documentation_v2_snapshot';

    public function __construct(private readonly CanonicalContentFactory $factory) {}

    public function run(): void
    {
        DB::transaction(function (): void {
            $this->snapshotCurrentContent();

            $lessons = DB::table('lessons')->whereNull('retired_at')->orderBy('track_id')->orderBy('position')->get();
            $trackTitles = DB::table('tracks')->pluck('title', 'id');
            if ($lessons->count() !== 432) {
                throw new RuntimeException("Documentation curriculum requires exactly 432 active lessons; found {$lessons->count()}.");
            }

            foreach ($lessons as $lesson) {
                $existing = json_decode((string) $lesson->learning_content, true) ?: [];
                if ((int) ($existing['contentRevision'] ?? 0) >= 2) {
                    continue;
                }
                $criteria = DB::table('rubric_criteria')->where('lesson_id', $lesson->id)->orderBy('position')->get()
                    ->map(function (object $criterion): array {
                        $value = (array) $criterion;
                        $value['terms'] = json_decode((string) $criterion->terms, true) ?: [];

                        return $value;
                    })->all();
                $lessonData = [...(array) $lesson, 'track_title' => (string) $trackTitles[$lesson->track_id]];
                $content = $this->factory->lesson($lessonData, $criteria);
                $compatibilityAnswer = $this->compatibilityAnswer($content);
                DB::table('lessons')->where('id', $lesson->id)->update([
                    'learning_content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'content_depth' => 'full',
                    'explanation' => $content['overview']['summary']."\n\n".collect($content['sections'])->map(
                        fn (array $section): string => $section['title']."\n".implode("\n\n", $section['paragraphs']),
                    )->implode("\n\n"),
                    'model_answer' => $compatibilityAnswer,
                    'version' => max(2, (int) $lesson->version + ((int) ($existing['contentRevision'] ?? 0) < 2 ? 1 : 0)),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    private function compatibilityAnswer(array $content): string
    {
        $focus = collect($content['focusPoints'])->map(
            fn (array $point): string => $point['title'].': '.$point['explanation'],
        )->implode(' ');
        $verification = implode(' ', $content['production']['verification']);

        return Str::words($content['overview']['summary'].' '.$focus.' Failure: '.$content['production']['failure'].' Verification: '.$verification, 220, '');
    }

    private function snapshotCurrentContent(): void
    {
        if (DB::table('admin_audit_logs')->where('action', self::SNAPSHOT_ACTION)->exists()) {
            return;
        }

        foreach (DB::table('lessons')->whereNull('retired_at')->get() as $lesson) {
            $questions = DB::table('lesson_questions')->where('lesson_id', $lesson->id)->orderBy('version')->orderBy('position')->get()
                ->map(function (object $question): array {
                    return [
                        ...(array) $question,
                        'options' => DB::table('question_options')->where('lesson_question_id', $question->id)->orderBy('position')->get()->map(fn (object $row): array => (array) $row)->all(),
                        'rubric' => DB::table('question_rubric_criteria')->where('lesson_question_id', $question->id)->orderBy('position')->get()->map(fn (object $row): array => (array) $row)->all(),
                    ];
                })->all();
            DB::table('content_revisions')->insert([
                'id' => (string) Str::ulid(), 'actor_id' => null,
                'resource_type' => 'lesson', 'resource_id' => $lesson->id,
                'version' => (int) $lesson->version,
                'snapshot' => json_encode(['lesson' => (array) $lesson, 'questions' => $questions], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        DB::table('admin_audit_logs')->insert([
            'id' => (string) Str::ulid(), 'actor_id' => null,
            'action' => self::SNAPSHOT_ACTION, 'resource_type' => 'curriculum', 'resource_id' => null,
            'metadata' => json_encode(['schema_version' => 2, 'lesson_count' => 432], JSON_THROW_ON_ERROR),
            'request_id' => null, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
