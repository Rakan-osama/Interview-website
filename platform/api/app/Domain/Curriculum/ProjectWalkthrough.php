<?php

namespace App\Domain\Curriculum;

final class ProjectWalkthrough
{
    public static function for(string $slug): ?array
    {
        $spec = (require database_path('curriculum/project-walkthroughs.php'))[$slug] ?? null;
        if ($spec === null) {
            return null;
        }

        $spec['milestones'] = array_map(
            fn (string $milestone, array $definition): array => [
                'id' => $milestone, 'title' => $definition[0],
                'tasks' => array_map(
                    fn (string $key, array $task): array => [
                        'id' => $key, 'title' => $task[0], 'deliverable' => $task[1],
                        'verification' => $task[2], 'lessonIndexes' => $task[3],
                    ],
                    array_keys($definition[1]), array_values($definition[1]),
                ),
            ],
            array_keys($spec['milestones']), array_values($spec['milestones']),
        );
        if ($slug === 'project-2') {
            $spec['visuals'] = WalletTeaching::visuals();
            $spec['references'] = WalletTeaching::SOURCES;
            $spec['providerFixture'] = file_get_contents(database_path('curriculum/wallet-provider-fixture.php'));
        }

        return $spec;
    }

    public static function validate(): array
    {
        $errors = [];
        foreach (require database_path('curriculum/project-specs.php') as $slug => [, $lessonKeys]) {
            $project = self::for($slug);
            if (! $project || ! filled($project['overview']) || ! filled($project['architecture']) || count($project['milestones']) < 2) {
                $errors[] = "Missing project walkthrough for {$slug}.";

                continue;
            }
            $ids = [];
            foreach ($project['milestones'] as $milestone) {
                if (! filled($milestone['title']) || count($milestone['tasks']) < 2) {
                    $errors[] = "Incomplete milestone {$slug}/{$milestone['id']}.";
                }
                foreach ($milestone['tasks'] as $task) {
                    $id = $task['id'];
                    if (isset($ids[$id]) || ! preg_match('/^[a-z0-9-]+$/', $id)
                        || ! filled($task['deliverable']) || ! filled($task['verification'])
                        || $task['lessonIndexes'] === [] || array_diff($task['lessonIndexes'], array_keys($lessonKeys))) {
                        $errors[] = "Invalid project task {$slug}/{$id}.";
                    }
                    $ids[$id] = true;
                }
            }
        }
        foreach (WalletTeaching::visuals() as $visual) {
            $nodes = $visual['data']['nodes'];
            $ids = array_column($nodes, 'id');
            if (! filled($visual['altText']) || count(array_unique($ids)) !== count($ids)
                || count(array_unique(array_map(fn ($node) => $node['x'].':'.$node['y'], $nodes))) !== count($nodes)) {
                $errors[] = "Invalid nodes or description for {$visual['id']}.";
            }
            foreach ($visual['data']['edges'] as $edge) {
                if (! in_array($edge['from'], $ids, true) || ! in_array($edge['to'], $ids, true)) {
                    $errors[] = "Unknown diagram node in {$visual['id']}.";
                }
            }
        }

        return $errors;
    }
}
