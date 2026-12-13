<?php

namespace App\Domain\Curriculum;

final class FoundationLessons
{
    public static function sources(string $track): array
    {
        return match ($track) {
            'data-contracts-time-numbers-36' => ['stripe-currencies', 'php-floats'],
            'data-structures-big-o-23', 'problem-solving-with-php-25' => ['mit-algorithms', 'php-arrays'],
            'operating-systems-concurrency-28' => ['ostep', 'software-engineering-google'],
            'distributed-systems-messaging-32' => ['lamport-clocks', 'google-sre'],
            default => ['software-engineering-google', 'fowler-cqrs', 'fowler-event-sourcing'],
        };
    }

    public static function entriesFor(string $track): array
    {
        $make = require database_path('curriculum/guided/support/canonical-entry.php');
        $entries = [];
        foreach (require database_path('curriculum/foundation-topics.php') as $slug => $topic) {
            [$title, $destination, $definition, $trace, $resolution, $mistake, $tradeoff, $terms] = $topic;
            if ($destination !== $track) {
                continue;
            }
            $checks = [];
            foreach ($terms as $term => $meaning) {
                $checks[] = ["In {$title}, what does {$term} mean?", $meaning];
            }
            $entry = $make('foundation:'.$slug, $slug, $title, 0, [
                'language' => 'text', 'sourceKeys' => self::sources($destination),
                'mechanism' => $definition, 'why' => 'The trace poses this concrete question: '.strtok($trace, "\n").'.',
                'pitfall' => $mistake, 'production' => $resolution.' '.$tradeoff, 'tradeoff' => $tradeoff,
                'terms' => $terms, 'keywords' => array_keys($terms), 'checks' => $checks,
                'interview' => "Review the {$title} trace. What follows from the stated assumptions, and how would you verify the decision?",
                'answer' => implode(' ', [$definition, $resolution, $mistake, $tradeoff]),
            ]);
            $entry['content']['overview']['summary'] = "Study {$title} through a worked trace and a separate contract check.";
            $entries[] = $entry;
        }

        return $entries;
    }

    public static function guided(): array
    {
        $review = require database_path('curriculum/guided/support/artifact-exercise.php');
        $lessons = [];
        $interviews = require database_path('curriculum/foundation-interviews.php');
        $cases = require database_path('curriculum/foundation-questions.php');
        foreach (require database_path('curriculum/foundation-topics.php') as $slug => $topic) {
            [$title, $track, $definition, $trace, $resolution, $mistake, $tradeoff, $terms] = $topic;
            [$transferTrace, $transferResult, $transferMistake] = (require database_path('curriculum/foundation-transfers.php'))[$slug];
            [$initial, $variation, $direct, $reasoning, $detailed, $commonMistake] = $interviews[$slug];
            $meanings = array_values($terms);
            $choices = [];
            $names = array_keys($terms);
            foreach ($names as $index => $term) {
                $other = ($index + 1) % 4;
                $last = ($index + 2) % 4;
                $choices[] = [$cases[$slug][$index], $term, $meanings[$index],
                    $names[$other], $meanings[$other], $names[$last], $meanings[$last]];
            }
            $sources = [];
            foreach (self::sources($track) as $key) {
                $source = config('curriculum_sources.sources.'.$key);
                $sources[$source['title']] = $source['url'];
            }
            $lesson = $review($definition, "Explain and verify {$title} using the supplied trace.", $trace,
                ['Identify the stated inputs and assumptions.', 'Trace the intermediate states before accepting the conclusion.', 'Check the result against the named boundary case.'],
                $resolution, $mistake, $resolution."\n\nTrade-off: ".$tradeoff,
                [$resolution, $mistake, $tradeoff], $sources,
                $transferTrace,
                $choices, [$initial, $transferResult], [$variation, $direct],
                label: 'Read and explain the trace');
            $lesson['examVersion'] = 7;
            $lesson['practiceReviewed'] = true;
            foreach ($lesson['questions'] as $position => &$question) {
                $question['weight'] = $position < 4 ? 15 : 20;
                if ($position < 4) {
                    continue;
                }
                $question['difficulty'] = $position === 4 ? 'mid-level' : 'senior';
                if ($position === 4) {
                    $question['answer'] = [
                        'direct' => $transferResult, 'reasoning' => $definition,
                        'detailed' => $tradeoff, 'commonMistake' => $transferMistake,
                        'followUp' => 'Which assumption limits the result in this case?', 'guidance' => $transferMistake.' '.$tradeoff,
                    ];
                } else {
                    $question['answer'] = compact('direct', 'reasoning', 'detailed', 'commonMistake') + [
                        'followUp' => 'How would you test this conclusion?', 'guidance' => $detailed,
                    ];
                }
                $answer = $question['answer'];
                $question['rubric'] = [
                    ['label' => 'Outcome', 'description' => $answer['direct'], 'weight' => 45],
                    ['label' => 'Mechanism', 'description' => $answer['reasoning'], 'weight' => 35],
                    ['label' => $position === 4 ? 'Limitation' : 'Verification', 'description' => $answer['detailed'], 'weight' => 20],
                ];
            }
            unset($question);
            $lessons['foundation:'.$slug] = $lesson;
        }

        return $lessons;
    }
}
