<?php

$entry = require __DIR__.'/canonical-entry.php';

return static function (string $track) use ($entry): array {
    $lessons = [];
    foreach (require dirname(__DIR__, 2).'/workshops/'.$track.'.php' as $key => $case) {
        $q = $case['questions'];
        $lessons[] = $entry($key, str_replace(':', '-', $key), $case['title'], count($lessons), [
            'language' => 'text', 'sourceKeys' => $case['sources'],
            'mechanism' => $q[0][1], 'why' => $case['context'], 'pitfall' => $case['mistake'],
            'production' => $q[4][2], 'tradeoff' => $q[5][2], 'terms' => $case['terms'],
            'keywords' => [...array_keys($case['terms']), ...explode(' ', strtolower(str_replace(',', '', $case['title'])))], 'checks' => array_map(fn ($row) => [$row[0], $row[1]], array_slice($q, 0, 4)),
            'interview' => $case['context'].' '.$q[2][0], 'answer' => implode(' ', [$case['definition'], $q[2][1], $q[2][2], $q[3][1], str_replace(['<=', '<'], ['is at or before', 'is before'], $q[3][2]), $case['mistake']]),
        ]);
    }

    return $lessons;
};
