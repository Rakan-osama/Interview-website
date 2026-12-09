<?php

namespace App\Domain\Curriculum;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;

final class CurriculumMetadata
{
    public static function for(string $key): ?array
    {
        static $metadata;
        $metadata ??= self::all(app(CurriculumCatalog::class));

        return $metadata[$key] ?? null;
    }

    public static function all(CurriculumCatalog $catalog): array
    {
        $metadata = [];
        $anchors = ['oop' => ['0-6'], 'solid' => ['2-0'], 'laravel' => ['19-0', 'sql-foundation:crud', '1-3'],
            'patterns' => ['1-8'], 'system-design' => ['19-0', '20-0'], 'sql' => [], 'apis' => ['19-0'],
            'problem-solving' => ['0-3'], 'security' => ['19-3'], 'computing' => [], 'delivery' => ['18-0'],
            'feature-design' => [], 'commerce' => ['20-5', '6-6'], 'engineering-practice' => []];
        foreach ($catalog->tracks() as $track) {
            $section = $catalog->sectionFor((string) $track['track']['legacyKey'])['slug'] ?? '';
            $previous = null;
            foreach ($track['lessons'] as $lesson) {
                $key = $lesson['legacyKey'];
                // The testing foundation and idempotency introduction are anchors themselves.
                $prerequisites = $previous ? [$previous] : ($anchors[$section] ?? []);
                if (in_array($key, ['18-0', '6-6'], true)) {
                    $prerequisites = $key === '18-0' ? [] : ['20-5'];
                }
                $metadata[$key] = [
                    'level' => in_array($section, ['php', 'oop', 'sql', 'computing', 'problem-solving'], true) ? 'foundation' : 'applied',
                    'prerequisiteKeys' => array_values(array_diff($prerequisites, [$key])),
                    'outcomes' => [GuidedLesson::find($key)['goal'] ?? $lesson['fields']['objective']],
                ];
                if (! str_starts_with($key, 'track-exam:')) {
                    $previous = $key;
                }
            }
        }
        foreach (require database_path('curriculum/backend-paths.php') as $slug => $path) {
            if ($slug !== 'senior-backend') {
                continue;
            }
            foreach ($path['modules'] as [, $keys]) {
                foreach ($keys as $key) {
                    $metadata[$key]['level'] = 'production';
                }
            }
        }

        return $metadata;
    }

    public static function validate(array $metadata): array
    {
        $errors = [];
        $visiting = [];
        $done = [];
        $visit = function (string $key) use (&$visit, &$errors, &$visiting, &$done, $metadata): void {
            if (isset($visiting[$key])) {
                $errors[] = "Prerequisite cycle at {$key}.";

                return;
            }
            if (isset($done[$key])) {
                return;
            }
            if (! isset($metadata[$key])) {
                $errors[] = "Unknown prerequisite {$key}.";

                return;
            }
            $visiting[$key] = true;
            foreach ($metadata[$key]['prerequisiteKeys'] as $dependency) {
                $visit($dependency);
            }
            unset($visiting[$key]);
            $done[$key] = true;
        };
        foreach (array_keys($metadata) as $key) {
            $visit($key);
        }

        return array_values(array_unique($errors));
    }
}
