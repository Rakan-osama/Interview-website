<?php

use App\Domain\Assessment\PracticeRubric;

return static function (array $prompts): array {
    return array_map(static function (array $tasks): Closure {
        return static function (array $lesson) use ($tasks): array {
            $lesson['examVersion'] = max(5, ($lesson['examVersion'] ?? 3) + 1);
            foreach ($lesson['questions'] as $position => &$question) {
                $question['weight'] ??= $position < 4 ? 15 : 20;
                if (isset($tasks[$position])) {
                    [$title, $prompt, $answer] = $tasks[$position];
                    $question['title'] = $title;
                    $question['prompt'] = $prompt;
                    $question['answer'] = array_replace($question['answer'], [
                        'direct' => $answer, 'reasoning' => $answer, 'detailed' => $answer,
                    ]);
                }
                if ($position >= 4 && ($question['artifact']['kind'] ?? null) !== 'php-practice') {
                    $question['rubric'] = PracticeRubric::fromWorkedAnswer($question['answer']['detailed']);
                }
            }
            unset($question);

            return $lesson;
        };
    }, $prompts);
};
