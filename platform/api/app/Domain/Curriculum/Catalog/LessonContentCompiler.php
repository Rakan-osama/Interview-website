<?php

namespace App\Domain\Curriculum\Catalog;

use App\Domain\Curriculum\GuidedLesson;
use App\Domain\Curriculum\LearningVocabulary;
use App\Domain\Curriculum\InterviewCoverage;

final class LessonContentCompiler
{
    public const CONTENT_REVISION = 4;

    public function __construct(private readonly InterviewCoverage $interview) {}

    public function compile(LessonDefinition $definition): array
    {
        $content = [
            ...$definition->content,
            'schemaVersion' => 2,
            'contentRevision' => self::CONTENT_REVISION,
            'depth' => 'full',
        ];
        if (str_contains($content['production']['failure'] ?? '', 'without proving')
            && str_starts_with($content['workedExample']['scenario'] ?? '', 'The team is implementing ')) {
            $content = $this->compileWorkshop($definition, $content);
        }
        if (str_contains($content['commonMistakes'][0]['mistake'] ?? '', 'without proving')) {
            $content = $this->compileFailureReview($definition, $content);
        }
        $content['glossary'] = LearningVocabulary::for($definition->legacyKey, $definition->title, $content['glossary'] ?? []);
        $topics = $this->interview->topics($definition);
        if ($topics !== []) {
            $content['interviewTopics'] = $topics;
        } else {
            $content['interviewExamTopics'] = $this->interview->examTopics($definition);
        }
        $sourceKeys = array_values(array_unique([...$definition->sourceKeys, ...array_column($topics, 'sourceKey')]));
        $fields = [
            ...$definition->fields,
            'slug' => $definition->slug,
            'title' => $definition->title,
            'position' => $definition->position,
            'content_depth' => 'full',
            'learning_content' => $content,
        ];
        $hash = hash('sha256', json_encode([
            'trackLegacyKey' => $definition->trackLegacyKey,
            'fields' => $fields,
            'criteria' => $definition->criteria,
            'sourceKeys' => $sourceKeys,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        $fields['learning_content']['contentHash'] = $hash;

        return [
            'fields' => $fields,
            'hash' => $hash,
            'criteria' => $definition->criteria,
            'sourceKeys' => $sourceKeys,
        ];
    }

    /** Keep saved check IDs and section anchors while replacing imported boilerplate. */
    private function compileFailureReview(LessonDefinition $definition, array $content): array
    {
        $lesson = GuidedLesson::find($definition->legacyKey);
        $question = $lesson['questions'][0];
        $wrong = collect($question['options'])->firstWhere('correct', false);
        $why = $question['answer']['reasoning'];
        $result = $lesson['expected'];
        $scenario = static fn (array $item): string => trim(($item['artifact']['content'] ?? '')."\n".$item['prompt']);
        $failure = $scenario($question)."\n".'Incorrect prediction — '.$wrong['text'];
        $content['commonMistakes'][0] = [
            'mistake' => $failure, 'consequence' => $wrong['rationale'], 'correction' => $question['answer']['direct'],
        ];
        $content['failureModes'][0] = [
            'cause' => $failure, 'symptom' => $wrong['rationale'], 'prevention' => $why,
            'recovery' => implode(' ', $lesson['steps']), 'monitoring' => $result,
        ];
        if (str_contains($content['production']['failure'] ?? '', 'without proving')) {
            $content['production']['failure'] = $lesson['hint'];
        }
        if (str_contains(json_encode($content['productionScenarios'] ?? []), 'without proving')) {
            $content['productionScenarios'] = [[
                'context' => $lesson['goal'], 'decision' => implode(' ', $lesson['steps']), 'constraints' => $result,
            ]];
        }
        $checks = [
            'check-guarantee' => str_starts_with($definition->legacyKey, 'se:patterns-')
                ? [$lesson['questions'][5]['prompt'], $lesson['questions'][5]['answer']['direct']]
                : [$definition->fields['interview_question'], $definition->fields['model_answer']],
            'check-mechanism' => [$scenario($question), $question['answer']['direct']."\n".$why],
            'check-example' => [$lesson['goal'], implode(' ', $lesson['steps'])."\n".$result],
            'check-failure' => [$scenario($lesson['questions'][1]), $lesson['questions'][1]['answer']['direct']."\n".$lesson['questions'][1]['answer']['reasoning']],
        ];
        foreach ($content['quickChecks'] as &$check) {
            if (isset($checks[$check['id']])) {
                [$check['question'], $check['answer']] = $checks[$check['id']];
                $check['answer'] = preg_replace('/(?<![.!?])$/u', '.', trim($check['answer']));
            }
        }

        return $content;
    }

    /** Replace legacy scaffolding only. Keep section IDs and check anchors for saved links. */
    private function compileWorkshop(LessonDefinition $definition, array $content): array
    {
        $lesson = GuidedLesson::find($definition->legacyKey);
        if (! $lesson || isset($lesson['trackExam']) || ($lesson['teaching']['focusedPractice'] ?? false)) {
            return $content;
        }
        $input = $content['workedExample']['input'];
        $decision = $content['workedExample']['decision'];
        $steps = $lesson['steps'];
        $goal = $lesson['goal'];
        $result = $lesson['expected'];
        $hint = $lesson['hint'];
        $checks = $lesson['exercise']['verification'] ?? [$result, $hint];
        $content['overview']['learningOutcome'] = $input;
        $content['overview']['whyItMatters'] = $lesson['intro'];
        $content['mechanismSteps'] = array_map(
            fn ($step, $i) => ['title' => 'Step '.($i + 1), 'description' => $step],
            $steps, array_keys($steps)
        );
        $content['workedExample'] = [
            'title' => $definition->title, 'scenario' => $goal, 'input' => $lesson['starter'],
            'decision' => $hint, 'outcome' => $result, 'explanation' => implode(' ', $steps),
        ];
        $content['artifacts'][0] = array_replace($content['artifacts'][0], [
            'label' => $definition->title, 'purpose' => $goal, 'content' => $lesson['starter'],
            'language' => str_starts_with($lesson['starter'], '<?php') ? 'php' : 'plain-text',
            'walkthrough' => $steps, 'expectedResult' => $result,
        ]);
        $content['verificationChecklist'] = $checks;
        $content['production']['constraints'] = [$goal];
        $content['production']['monitoring'] = [$result];
        $content['production']['verification'] = $checks;
        $content['productionScenarios'] = [['context' => $input, 'decision' => $decision, 'constraints' => $hint]];
        $content['guidedQuestions'] = [
            ['question' => $input, 'answer' => $decision],
            ['question' => $goal, 'answer' => implode(' ', $steps).' '.$result],
        ];
        foreach ($content['sections'] as &$section) {
            $replacement = match ($section['id']) {
                'how-it-works' => [array_slice($steps, 0, 1), array_slice($steps, 1)],
                'worked-example' => [[$goal], []],
                'common-mistakes' => [[$hint], []],
                'production-use' => [[$result], array_values(array_diff($checks, [$result, $hint], $steps))],
                default => null,
            };
            if ($replacement) {
                [$section['paragraphs'], $section['bullets']] = $replacement;
            }
        }
        unset($section);

        return $content;
    }
}
