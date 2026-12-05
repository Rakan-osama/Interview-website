<?php

namespace App\Domain\Curriculum;

use App\Domain\Assessment\PracticeRubric;

final class BrowserPractice
{
    public static function addTo(array $lesson): array
    {
        $exercise = $lesson['exercise'] ?? null;
        $fixture = ($exercise['kind'] ?? null) === 'fixture';
        if (($exercise && ! $fixture) || (! $fixture && ($lesson['examVersion'] ?? 3) >= 5)) {
            return $lesson;
        }

        $lesson['examVersion'] = max(5, ($lesson['examVersion'] ?? 3) + 1);
        foreach ($lesson['questions'] as $position => &$question) {
            $question['weight'] = $position < 4 ? 15 : ($position === 4 ? 0 : 40);
            if ($position === 4) {
                $question['title'] = 'Fix the program';
                $question['prompt'] = $lesson['goal'];
                $question['artifact'] = [
                    'kind' => 'php-practice', 'language' => 'php', 'content' => $lesson['starter'],
                    'checks' => $lesson['checks'], 'expected' => $lesson['expected'],
                ];
                if ($fixture) {
                    $question['artifact']['localRun'] = [
                        'fileName' => $exercise['fileName'],
                        'requirements' => $exercise['requirements'],
                        'command' => $exercise['runCommand'],
                    ];
                }
                $question['answer'] = [
                    'direct' => $lesson['expected'],
                    'reasoning' => implode(' ', $lesson['steps']),
                    'detailed' => implode(' ', $lesson['steps']),
                    'commonMistake' => $lesson['hint'],
                    'code' => $lesson['solution'],
                ];
                $question['rubric'] = [];
            }
            if ($position === 5) {
                $question['rubric'] = PracticeRubric::fromWorkedAnswer($question['answer']['detailed']);
            }
        }
        unset($question);

        return $lesson;
    }
}
