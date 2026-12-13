<?php

namespace App\Domain\Curriculum;

final class FocusedDesign
{
    public const TRACKS = [
        'oop-solid-1' => ['1-3', '2-0', 'php-oop:method-overrides', '1-8'],
        'solid-principles' => ['1-1', '1-4', '1-2', '1-5', '1-0'],
        'design-patterns-7' => [
            'se:patterns-creational:abstract-factory', 'se:patterns-creational:prototype', 'se:patterns-creational:singleton',
            'se:patterns-creational:factory-method', 'se:patterns-creational:builder',
            'se:patterns-structural:bridge', 'se:patterns-structural:composite', 'se:patterns-structural:flyweight',
            'se:patterns-structural:adapter', 'se:patterns-structural:decorator', 'se:patterns-structural:facade', 'se:patterns-structural:proxy',
            'se:patterns-behavioral:interpreter', 'se:patterns-behavioral:iterator', 'se:patterns-behavioral:mediator',
            'se:patterns-behavioral:memento', 'se:patterns-behavioral:template-method', 'se:patterns-behavioral:visitor',
            'se:patterns-behavioral:strategy', 'se:patterns-behavioral:observer', 'se:patterns-behavioral:command',
            'se:patterns-behavioral:state', 'se:patterns-behavioral:chain-of-responsibility', '7-3',
        ],
    ];

    public const TRACK_ALIASES = [
        'abstraction-interfaces-2' => 'oop-solid-1',
        'software-engineering-patterns-creational' => 'design-patterns-7',
        'software-engineering-patterns-structural' => 'design-patterns-7',
        'software-engineering-patterns-behavioral' => 'design-patterns-7',
    ];

    public const MERGED = [
        '1-6' => 'php-oop:method-overrides', '2-1' => '2-0',
        '7-0' => 'se:patterns-behavioral:strategy', '7-1' => 'se:patterns-structural:adapter',
        '7-2' => 'se:patterns-behavioral:observer', '7-4' => 'se:patterns-structural:decorator',
        '7-5' => 'se:patterns-creational:factory-method', '7-6' => 'se:patterns-behavioral:command',
    ];

    private const ARCHIVED = [
        'oop-solid-1' => [
            'php-oop:instance-state', 'php-oop:method-parameters', '1-9', 'php-oop:resource-lifetime',
            '0-15', '1-7', '10-3', '0-21', 'php-oop:object-cloning',
            '2-2', '2-3', '2-4', '2-5', '2-6', '2-7', 'php-oop:anonymous-classes',
        ],
        'design-patterns-7' => [
            '7-7',
        ],
    ];

    public static function retirements(): array
    {
        return self::MERGED + array_fill_keys(array_merge(...array_values(self::ARCHIVED)), null);
    }

    public static function archiveTrack(string $key): ?string
    {
        foreach (self::ARCHIVED as $track => $keys) {
            if (in_array($key, $keys, true)) {
                return $track;
            }
        }

        return null;
    }

    public static function topic(string $key): ?array
    {
        static $topics;
        $topics ??= (require database_path('curriculum/focused-oop-solid.php'))
            + (require database_path('curriculum/focused-patterns.php'));

        if (! isset($topics[$key])) {
            return null;
        }
        static $reviews;
        $reviews ??= require database_path('curriculum/focused-reviews.php');

        return $topics[$key] + ['review' => $reviews[$key]];
    }

    public static function group(string $key): ?string
    {
        return match (true) {
            str_starts_with($key, 'se:patterns-creational:') => 'Creational',
            str_starts_with($key, 'se:patterns-structural:') => 'Structural',
            str_starts_with($key, 'se:patterns-behavioral:') => 'Behavioral',
            $key === '7-3' => 'Data access',
            default => null,
        };
    }

    public static function visual(string $key): ?array
    {
        $labels = self::topic($key)['visual'] ?? null;
        if (! $labels) {
            return null;
        }
        $title = self::topic($key)['title'].' flow';
        $flow = implode(' → ', $labels);

        return [
            'id' => 'focused-'.str_replace(':', '-', $key), 'kind' => 'flow', 'schemaVersion' => 1,
            'title' => $title, 'caption' => $flow, 'altText' => $flow,
            'data' => [
                'nodes' => array_map(fn ($i, $label) => ['id' => "step-{$i}", 'label' => $label], array_keys($labels), $labels),
                'edges' => [['from' => 'step-0', 'to' => 'step-1'], ['from' => 'step-1', 'to' => 'step-2']],
            ],
        ];
    }

    public static function revise(string $key, array $lesson): array
    {
        $topic = self::topic($key);
        $lesson['examVersion'] = 8;
        $lesson['practiceReviewed'] = true;
        $lesson['intro'] = $topic['definition'];
        $lesson['teaching'] = self::teaching($topic);
        if ($key === '7-3') {
            $lesson = self::repositoryLab($lesson);
        }
        [$prompt, $evidence, $rubric] = $topic['practice'];
        $artifact = ['kind' => 'code review', 'language' => 'text', 'content' => $evidence];
        $answer = implode(' ', $rubric);
        $lesson['questions'][5] = GuidedLesson::question('short_answer', $prompt, $artifact, $answer) + [
            'title' => 'Interview exercise', 'weight' => 40, 'rubric' => self::rubric($rubric),
        ];
        foreach ($lesson['questions'] as $index => &$question) {
            $question['weight'] = $index < 4 ? 15 : ($index === 4 ? 0 : 40);
        }
        unset($question);

        $lesson['goal'] = $topic['review'][0];
        [, $question, $failure, $verification] = $topic['review'];
        $lesson['teaching']['interview']['followUps'][] = [
            'question' => $question, 'guidance' => $failure.' '.$verification,
        ];

        return $lesson;
    }

    public static function rubric(array $items): array
    {
        $weight = intdiv(100, count($items));

        return array_map(fn (int $index, string $criterion): array => [
            'label' => $index === 0 ? 'Explain the design' : ($index === 1 ? 'Handle the trade-off' : 'Verify behavior'),
            'description' => $criterion, 'terms' => [],
            'weight' => $index === count($items) - 1 ? 100 - $index * $weight : $weight,
        ], array_keys($items), $items);
    }

    private static function teaching(array $topic): array
    {
        $examples = array_map(fn ($sample) => [
            'title' => $sample[0], 'language' => 'php', 'code' => "<?php\n".$sample[1],
            'expected' => $sample[2], 'walkthrough' => $sample[3], 'runnable' => true,
        ], $topic['examples']);

        return [
            'presentation' => 'deep', 'focusedPractice' => true, 'opening' => $examples[0], 'examples' => $examples,
            'sections' => array_map(fn ($section) => ['title' => $section[0], 'text' => $section[1]], $topic['sections']),
            'interview' => ['answer' => $topic['interview'][0], 'followUps' => [['question' => $topic['interview'][1], 'guidance' => $topic['interview'][2]]]],
            'designVisual' => $topic['visual'] ?? null,
        ];
    }

    private static function repositoryLab(array $lesson): array
    {
        $lesson['starter'] = <<<'PHP'
            <?php
            interface UnpaidInvoiceRepository {
                public function unpaidIdsForAccount(int $account): array;
            }
            final class InMemoryInvoices implements UnpaidInvoiceRepository {
                public function __construct(private array $rows) {}
                public function unpaidIdsForAccount(int $account): array {
                    $ids = [];
                    foreach ($this->rows as [$id, $owner, $paid]) {
                        if (!$paid) {
                            $ids[] = $id;
                        }
                    }
                    return $ids;
                }
            }
            $repo = new InMemoryInvoices([[12, 1, false], [14, 1, true], [19, 2, false], [23, 1, false]]);
            PHP;
        $lesson['solution'] = str_replace('if (!$paid)', 'if ($owner === $account && !$paid)', $lesson['starter']);
        $lesson['goal'] = 'Repair the unpaid-invoice repository so every result belongs to the requested account.';
        $lesson['steps'] = ['Read the account and paid flags on each stored row.', 'Filter rows by the requested account and unpaid state inside the repository.', 'Verify that an account with no outstanding invoices receives an empty list.'];
        $lesson['expected'] = 'Account 1 receives invoice IDs 12 and 23, account 2 receives ID 19, and account 3 receives an empty list.';
        $lesson['hint'] = 'The repository receives an account identifier. Use it when deciding which stored rows belong in the result.';
        $lesson['checks'] = <<<'PHP'
            foreach ([
                'own unpaid invoices' => $repo->unpaidIdsForAccount(1) === [12, 23],
                'second account' => $repo->unpaidIdsForAccount(2) === [19],
                'missing account' => $repo->unpaidIdsForAccount(3) === [],
                'repeatable result' => $repo->unpaidIdsForAccount(1) === [12, 23],
            ] as $label => $passed) {
                echo ($passed ? 'PASS ' : 'FAIL '), $label, PHP_EOL;
            }
            PHP;
        unset($lesson['exercise']);
        $lesson['questions'][4] = GuidedLesson::question('artifact_analysis', $lesson['goal'], [
            'kind' => 'php-practice', 'language' => 'php', 'content' => $lesson['starter'],
            'checks' => $lesson['checks'], 'expected' => $lesson['expected'],
        ], $lesson['expected']) + ['title' => 'Repair the repository', 'rubric' => []];
        $lesson['questions'][4]['answer']['code'] = $lesson['solution'];

        return $lesson;
    }
}
