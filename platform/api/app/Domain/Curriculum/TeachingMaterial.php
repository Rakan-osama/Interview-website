<?php

namespace App\Domain\Curriculum;

/** Assemble existing topic-specific worked material without inventing technical claims. */
final class TeachingMaterial
{
    public static function expand(string $key, array $lesson): array
    {
        if (isset($lesson['trackExam'])) {
            return $lesson;
        }
        static $focus;
        $focus ??= require database_path('curriculum/teaching-focus.php');
        $profile = $focus[$key] ?? [];
        $lesson['teaching'] ??= self::fromWorkshop($lesson);
        $teaching = &$lesson['teaching'];
        $teaching['presentation'] = $profile['presentation'] ?? match (true) {
            ($lesson['exercise']['kind'] ?? null) === 'artifact' => 'scenario',
            ($lesson['exercise']['kind'] ?? null) === 'fixture' => 'code',
            strlen($lesson['starter']) < 460 => 'focused',
            default => 'code',
        };
        $teaching['interview'] = [
            'answer' => $profile['answer'] ?? $lesson['intro'],
            'followUps' => isset($profile['followUps'])
                ? array_map(fn ($item) => ['question' => $item[0], 'guidance' => $item[1]], $profile['followUps'])
                : [['question' => 'What result would demonstrate the guarantee?', 'guidance' => $lesson['expected']]],
        ];
        if (isset($profile['opening'])) {
            $teaching['opening'] = $profile['opening'];
        }
        if (isset($profile['example'])) {
            $teaching['examples'][] = $profile['example'] + ['runnable' => false];
        }
        array_push($teaching['sections'], ...($profile['sections'] ?? []));
        $teaching['references'] = array_values(collect([...($teaching['references'] ?? $lesson['sources']), ...($profile['references'] ?? [])])->unique('url')->all());
        $teaching['visualIds'] = $profile['visuals'] ?? [];

        return $lesson;
    }

    private static function fromWorkshop(array $lesson): array
    {
        $transfer = collect($lesson['questions'])->filter(fn (array $q): bool => ! empty($q['artifact']['content']) && $q['artifact']['content'] !== $lesson['starter']
            && ($q['artifact']['kind'] ?? '') !== 'php-practice')
            ->sortBy(fn (array $q): int => $q['type'] === 'artifact_analysis' ? 0 : 1)->first();
        if (! $transfer) {
            throw new \LogicException('A teaching lesson needs a separate transfer scenario.');
        }
        return [
            'provenance' => 'Authored workshop, reference fix and practice scenario.',
            'references' => $lesson['sources'],
            'sections' => [
                ['title' => 'Reason through the mechanism', 'text' => implode(' ', $lesson['steps'])],
                ['title' => 'Verify the result', 'text' => $lesson['expected']],
            ],
            'examples' => [
                ['title' => $lesson['goal'], 'language' => isset($lesson['exercise']) ? 'text' : 'php',
                    'code' => $lesson['solution'], 'expected' => $lesson['expected'],
                    'walkthrough' => implode(' ', $lesson['steps']), 'runnable' => false],
                ['title' => 'Transfer the idea to a different input',
                    'language' => $transfer['artifact']['language'] ?? 'text',
                    'code' => $transfer['artifact']['content'],
                    'expected' => $transfer['answer']['direct'],
                    'walkthrough' => $transfer['prompt'].' '.$transfer['answer']['reasoning'], 'practiceReference' => true,
                    'runnable' => false],
            ],
        ];
    }
}
