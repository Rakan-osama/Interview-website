<?php

namespace App\Domain\Curriculum\Catalog;

use App\Domain\Curriculum\GuidedLesson;
use Illuminate\Support\Facades\DB;

final class QuestionSetAudit
{
    public function __construct(private CurriculumCatalog $catalog, private LessonContentCompiler $compiler) {}

    public function compare(): array
    {
        $published = DB::table('lessons')->get(['id', 'legacy_key', 'retired_at'])->keyBy('legacy_key');
        $questions = DB::table('lesson_questions')->orderBy('position')
            ->get()->groupBy('lesson_id');
        $options = DB::table('question_options')->orderBy('position')
            ->get(['lesson_question_id','text','is_correct','rationale'])->groupBy('lesson_question_id');
        $criteria = DB::table('question_rubric_criteria')->orderBy('position')
            ->get(['lesson_question_id','label','description','weight','evidence_terms'])->groupBy('lesson_question_id');
        $prompts = [];
        $findings = [];
        $rows = [];
        foreach ($this->catalog->lessons() as $lesson) {
            $key = $lesson->legacyKey;
            $definition = GuidedLesson::find($key);
            $version = $definition['examVersion'] ?? 3;
            $record = $published->get($key);
            $sets = $questions->get($record?->id, collect());
            $latest = $sets->max('version');
            $existing = $sets->where('version', $version)->values();
            $authored = $definition['questions'] ?? [];
            $compiled = $this->compiler->compile($lesson);
            $answer = $compiled['fields']['model_answer'];
            $sentences = preg_split('/(?<=[.?!])\s+/u', trim($answer));
            if (count(array_unique($sentences)) !== count($sentences) || str_contains($answer, 'The main failure to prevent is:')) {
                $findings['repeatedModel'][] = $key;
            }
            $changes = [];
            foreach ($authored as $i => $question) {
                $prompt = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $question['prompt'])));
                if (isset($prompts[$prompt])) {
                    $findings['duplicatePrompt'][] = [$prompts[$prompt], "$key#$i"];
                }
                $prompts[$prompt] = "$key#$i";
                $a = $question['answer'];
                if ($a['direct'] === $a['reasoning'] && $a['direct'] === $a['detailed']) {
                    $findings['identicalAnswerFields'][] = "$key#$i";
                }
                if (str_starts_with($a['commonMistake'], 'Check the proposed answer against')) {
                    $findings['genericMistake'][] = "$key#$i";
                }
                $old = $existing->get($i);
                if (! $old) {
                    continue;
                }
                $choices = $options->get($old->id, collect())->map(fn ($o) => [
                    'text' => $o->text, 'correct' => (bool) $o->is_correct, 'rationale' => $o->rationale,
                ])->all();
                $rubric = $criteria->get($old->id, collect())->map(fn ($r) => [
                    $r->label, $r->description, (int) $r->weight, json_decode($r->evidence_terms, true),
                ])->all();
                $expected = array_map(fn ($r) => [
                    $r['label'], $r['description'], $r['weight'] ?? 25, $r['terms'] ?? [],
                ], $question['rubric'] ?? []);
                if ($old->prompt !== $question['prompt'] || json_decode($old->answer, true) != $a
                    || (int) $old->position !== $i || $old->type !== $question['type']
                    || $old->slug !== ($question['slug'] ?? 'exam-'.($i + 1))
                    || $old->difficulty !== ($question['difficulty'] ?? 'applied')
                    || $old->context !== ($question['context'] ?? null)
                    || json_decode($old->artifact ?? 'null', true) != ($question['artifact'] ?? null)
                    || (int) $old->weight !== ($version >= 5 ? $question['weight'] : ($i < 4 ? 25 : 0))
                    || $choices != ($question['options'] ?? [])
                    || (isset($question['rubric']) && $rubric !== $expected)) {
                    $changes[] = $i;
                }
            }
            if ($latest > $version || ($existing->isNotEmpty() && ($changes || count($authored) !== $existing->count()))) {
                $findings['versionConflict'][] = $key;
            }
            $rows[$key] = ['track' => $lesson->trackLegacyKey, 'slug' => $lesson->slug,
                'hash' => $compiled['hash'], 'publishedVersion' => $latest, 'sourceVersion' => $version,
                'questions' => count($authored), 'restore' => $record?->retired_at !== null,
                'newQuestions' => $existing->isEmpty() ? count($authored) : 0];
        }
        return ['counts' => array_map('count', $findings), 'findings' => $findings, 'lessons' => $rows];
    }
}
