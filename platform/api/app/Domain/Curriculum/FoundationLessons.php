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
        foreach (require database_path('curriculum/foundation-topics.php') as $slug => $topic) {
            [$title, $track, $definition, $trace, $resolution, $mistake, $tradeoff, $terms] = $topic;
            [$transferTrace, $transferResult, $transferMistake] = (require database_path('curriculum/foundation-transfers.php'))[$slug];
            $meanings = array_values($terms);
            $choices = [];
            foreach (array_keys($terms) as $index => $term) {
                $choices[] = ["For {$title}, which explanation of {$term} applies?", $meanings[$index],
                    $meanings[$index], $meanings[($index + 1) % 4], 'That describes a different term in this model.',
                    $meanings[($index + 2) % 4], 'Distinguish this operation from the one the question names.'];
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
                "Independent scenario for {$title}\n".$transferTrace."\nVocabulary\n".implode("\n", array_map(fn ($term, $meaning) => $term.': '.$meaning, array_keys($terms), $meanings)),
                $choices, ["Diagnose the central reasoning mistake in the {$title} trace.", $transferMistake.' '.$transferResult],
                ["How would you verify {$title} without assuming the conclusion?", $transferResult.' '.$tradeoff],
                label: 'Read and explain the trace');
            $lesson['examVersion'] = 7;
            $lesson['practiceReviewed'] = true;
            foreach ($lesson['questions'] as $position => &$question) {
                $question['weight'] = $position < 4 ? 15 : 20;
                if ($position >= 4) {
                    $question['rubric'] = [
                        ['label' => 'Trace the concrete outcome', 'description' => $transferResult, 'weight' => 50],
                        ['label' => 'Respect the assumption and limitation', 'description' => $transferMistake.' '.$tradeoff, 'weight' => 50],
                    ];
                }
            }
            unset($question);
            $lessons['foundation:'.$slug] = $lesson;
        }

        return $lessons;
    }
}
