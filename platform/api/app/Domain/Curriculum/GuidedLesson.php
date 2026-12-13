<?php

namespace App\Domain\Curriculum;

final class GuidedLesson
{
    public static function find(?string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function all(): array
    {
        static $lessons;
        if ($lessons === null) {
            $load = static fn (string $file): array => require $file;
            $catalog = [];
            foreach (glob(database_path('curriculum/guided/*.php')) ?: [] as $file) {
                $batch = $load($file);
                if (array_intersect_key($catalog, $batch)) {
                    throw new \LogicException("Duplicate guided lesson in {$file}.");
                }
                $catalog += $batch;
            }
            foreach (glob(database_path('curriculum/guided/reviewed/*.php')) ?: [] as $file) {
                foreach ($load($file) as $key => $revision) {
                    if (! isset($catalog[$key]) || (isset($revision['questions'])
                        && ($catalog[$key]['examVersion'] ?? 3) >= ($revision['examVersion'] ?? 0))) {
                        throw new \LogicException("Question-set review for {$key} must advance an existing version.");
                    }
                    $catalog[$key] = array_replace($catalog[$key], $revision);
                }
            }
            $catalog = array_map(BrowserPractice::addTo(...), $catalog);
            foreach (glob(database_path('curriculum/guided/practice/*.php')) ?: [] as $file) {
                foreach ($load($file) as $key => $revise) {
                    $previous = $catalog[$key] ?? throw new \LogicException("Unknown practice lesson {$key}.");
                    $revised = $revise($previous);
                    if (str_starts_with($key, 'track-exam:') || $revised['examVersion'] <= ($previous['examVersion'] ?? 3)) {
                        throw new \LogicException("Invalid practice revision for {$key}.");
                    }
                    $catalog[$key] = $revised + ['practiceReviewed' => true];
                }
            }
            $lessons = [];
            $examReviews = $load(database_path('curriculum/exam-reviews.php'));
            $explanations = $load(database_path('curriculum/interview-explanations.php'));
            foreach ($catalog as $key => $lesson) {
                $lessons[$key] = FocusedDesign::topic($key)
                    ? FocusedDesign::revise($key, $lesson)
                    : TeachingMaterial::expand($key, $lesson);
                if (isset($lesson['trackExam'])) {
                    $exam = &$lessons[$key];
                    $exam['examVersion'] ??= 3;
                    $exam = self::explainChoices($exam);
                    if (count($examReviews[$key]) !== count($exam['questions']) - 4) {
                        throw new \LogicException("Incomplete written exam review for {$key}.");
                    }
                    foreach ($examReviews[$key] as $offset => [$reasoning, $detailed, $commonMistake]) {
                        $case = &$exam['questions'][$offset + 4];
                        $case['answer'] = array_replace($case['answer'], compact('reasoning', 'detailed', 'commonMistake'));
                        unset($case);
                    }
                    unset($exam);
                } elseif (! isset($lesson['questionFormat'])) {
                    $lessons[$key] = self::explainChoices($lessons[$key]);
                    $lessons[$key] = self::workshopReview($lessons[$key], isset($explanations[$key]));
                }
                if (isset($explanations[$key])) {
                    [$reasoning, $detailed, $commonMistake, $followUp, $guidance] = $explanations[$key];
                    $lessons[$key]['examVersion'] = 10;
                    $written = &$lessons[$key]['questions'][5];
                    $written['answer'] = array_replace($written['answer'], compact('reasoning', 'detailed', 'commonMistake', 'followUp', 'guidance'));
                    $written['difficulty'] = 'senior';
                    $written['rubric'] = FocusedDesign::rubric([$written['answer']['direct'], $reasoning, $detailed]);
                    unset($written);
                    $teaching = &$lessons[$key]['teaching'];
                    $teaching['interview']['followUps'][] = ['question' => $followUp, 'guidance' => $guidance];
                    unset($teaching);
                }
            }
            foreach ($load(database_path('curriculum/interview-variants.php')) as $key => $case) {
                $lesson = &$lessons[$key];
                if (count($lesson['questions']) !== 6 || $lesson['questions'][5]['weight'] < 20) {
                    throw new \LogicException("Check the base question set for {$key}");
                }
                $lesson['examVersion']++;
                $lesson['questions'][5]['weight'] -= $case['weight'];
                $lesson['questions'][] = $case;
                unset($lesson);
            }
        }

        return $lessons;
    }

    /** Keep the original answer to the unseen case separate from the workshop inputs. */
    private static function workshopReview(array $lesson, bool $hasInterview): array
    {
        foreach ([4, 5] as $position) {
            if (($position === 5 && $hasInterview) || ! isset($lesson['questions'][$position])) {
                continue;
            }
            $answer = &$lesson['questions'][$position]['answer'];
            if ($answer['direct'] !== $answer['reasoning']
                || ! str_starts_with($answer['commonMistake'], 'Check the proposed answer against')) {
                continue;
            }
            $checks = $lesson['exercise']['verification'] ?? [];
            $answer['reasoning'] = $lesson['intro'];
            $answer['commonMistake'] = 'Workshop safeguard — '.$lesson['hint'];
            if ($position === 4 && $checks) {
                $answer['detailed'] = "Verification in the related workshop
".implode("
", $checks);
            } else {
                $answer['detailed'] = "Related worked example
".$lesson['starter']."

".implode("
", $lesson['steps']);
                $answer['followUp'] = "Predict the observable result for this separate workshop input and explain why.
".$lesson['starter'];
                $answer['guidance'] = $lesson['expected'];
            }
            unset($answer);
        }

        return $lesson;
    }

    /** Publish the existing authored option rationales with their corresponding answers. */
    private static function explainChoices(array $lesson): array
    {
        $changed = false;
        foreach ($lesson['questions'] as &$question) {
            if ($question['type'] !== 'single_choice' || $question['answer']['direct'] !== $question['answer']['detailed']) {
                continue;
            }
            $options = collect($question['options']);
            $correct = $options->firstWhere('correct', true);
            $alternatives = $options->where('correct', false)->values();
            if (! $correct || $alternatives->count() < 2) {
                continue;
            }
            $wrong = $alternatives->first();
            $question['answer'] = array_replace($question['answer'], [
                'direct' => $correct['text'],
                'reasoning' => $correct['rationale'],
                'commonMistake' => 'Choosing “'.$wrong['text'].'” — '.$wrong['rationale'],
            ]);
            $changed = true;
        }
        unset($question);
        if ($changed) {
            $lesson['examVersion']++;
        }

        return $lesson;
    }

    public static function choice(string $prompt, array $artifact, array $options, string $explanation): array
    {
        return self::question('single_choice', $prompt, $artifact, $explanation) + [
            'options' => array_map(
                fn (array $option): array => ['text' => $option[0], 'correct' => $option[1], 'rationale' => $option[2]],
                $options,
            ),
        ];
    }

    public static function question(string $type, string $prompt, array $artifact, string $explanation): array
    {
        return [
            'type' => $type,
            'prompt' => $prompt,
            'artifact' => $artifact,
            'answer' => [
                'direct' => $explanation,
                'reasoning' => $explanation,
                'detailed' => $explanation,
                'commonMistake' => 'Check the proposed answer against the exact input and the observed behavior.',
            ],
        ];
    }
}
