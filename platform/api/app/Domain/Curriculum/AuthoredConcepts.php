<?php

namespace App\Domain\Curriculum;

use LogicException;

final class AuthoredConcepts
{
    public static function workshops(): array
    {
        static $workshops;
        if ($workshops === null) {
            $workshops = [];
            foreach (glob(database_path('curriculum/workshops/*.php')) as $file) {
                foreach (require $file as $key => $workshop) {
                    $workshops[str_replace(':', '-', $key)] = [$key, $workshop];
                }
            }
        }

        return $workshops;
    }

    public static function definitions(): array
    {
        $definitions = require database_path('curriculum/concept-definitions.php');
        foreach (require database_path('curriculum/specialist-definitions.php') as $group => $topics) {
            foreach ($topics as $slug => $definition) {
                $definitions['se-'.$group.'-'.$slug] = ['se:'.$group.':'.$slug, $definition];
            }
        }

        foreach (self::workshops() as $slug => [$key, $workshop]) {
            if (isset($definitions[$slug])) {
                throw new LogicException("Duplicate canonical concept {$slug}.");
            }
            $definitions[$slug] = [$key, $workshop['definition']];
        }

        return $definitions;
    }

    public static function content(string $slug): ?array
    {
        $entry = self::definitions()[$slug] ?? null;
        if (! $entry) {
            return null;
        }
        [$lessonKey, $definition] = $entry;
        $lesson = GuidedLesson::find($lessonKey) ?? throw new LogicException("Unknown example owner {$lessonKey} for {$slug}.");
        $mistake = $lesson['hint'];
        $verification = $lesson['exercise']['verification'] ?? $lesson['steps'];
        $misconception = $lesson['teaching']['misconceptions'][0] ?? null;
        $pitfall = $misconception
            ? $misconception['question'].' Avoid this answer: '.$misconception['mistake'].' '.$misconception['why']
            : $mistake;

        return [
            'schemaVersion' => 3, 'contentRevision' => 8,
            'summary' => $definition, 'definition' => $definition,
            'exampleLessonKey' => $lessonKey,
            'guidedQuestions' => [
                ['question' => 'What does this concept mean?', 'answer' => $definition],
                ['question' => 'How does the worked example apply it?', 'answer' => $lesson['intro'].' '.implode(' ', $lesson['steps'])],
                ['question' => 'What result should the example produce?', 'answer' => $lesson['expected']],
                ['question' => 'Which mistake should I avoid?', 'answer' => $mistake],
            ],
            'mechanismSteps' => array_map(fn (string $step, int $index): array => ['title' => 'Step '.($index + 1), 'description' => $step], $lesson['steps'], array_keys($lesson['steps'])),
            'whenToUse' => [$lesson['goal']], 'whenNotToUse' => [$pitfall],
            'productionScenarios' => [['context' => $lesson['starter'], 'decision' => $lesson['expected'], 'constraints' => $mistake]],
            'failureModes' => [['cause' => $pitfall, 'symptom' => 'The worked example violates its contract if it does not produce this required result: '.$lesson['expected'],
                'prevention' => implode(' ', $lesson['steps']),
                'recovery' => $misconception['correction'] ?? $mistake, 'monitoring' => implode(' ', $verification)]],
            'codeExamples' => [['label' => 'Worked example', 'language' => isset($lesson['exercise']) ? 'text' : 'php',
                'code' => $lesson['solution'], 'walkthrough' => implode(' ', $lesson['steps']), 'expectedResult' => $lesson['expected']]],
            'glossary' => [['term' => str_replace('-', ' ', $slug), 'definition' => $definition]],
            'verificationChecklist' => $verification,
            'reviewStatus' => 'automated_verified', 'reviewedAt' => null,
        ];
    }
}
