<?php

namespace App\Domain\Curriculum;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;

final class TrackProjectCases
{
    public static function all(CurriculumCatalog $catalog): array
    {
        $cases = require database_path('curriculum/project-cases.php');
        foreach ($catalog->tracks() as $entry) {
            $slug = $entry['track']['slug'];
            $section = $catalog->sectionFor((string) $entry['track']['legacyKey'])['slug'] ?? '';
            $projectSlug = match ($section) {
                'sql', 'commerce' => 'transactional-database',
                'security' => 'secure-api',
                'delivery', 'engineering-practice' => 'delivery',
                'computing', 'system-design' => 'redis-incident',
                'feature-design' => 'project-0',
                default => 'project-2',
            };
            if (isset($cases[$slug])) {
                $cases[$slug]['projectSlug'] = $projectSlug;

                continue;
            }
            $first = collect($entry['lessons'])->first(fn ($l) => ! str_starts_with($l['legacyKey'], 'track-exam:'));
            $guided = GuidedLesson::find($first['legacyKey']);
            $cases[$slug] = [
                'title' => $guided['goal'], 'source' => 'Track workshop: '.$first['title'],
                'constraint' => $guided['intro'], 'failure' => $guided['hint'],
                'code' => $guided['starter'], 'language' => isset($guided['exercise']) ? 'text' : 'php',
                'verification' => implode(' ', $guided['exercise']['verification'] ?? $guided['steps']),
                'expected' => $guided['expected'],
                'projectSlug' => $projectSlug,
            ];
        }

        return $cases;
    }
}
