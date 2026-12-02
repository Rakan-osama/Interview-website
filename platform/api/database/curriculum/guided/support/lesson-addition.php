<?php

use App\Domain\Curriculum\GuidedLesson;

$makeCanonicalEntry = require __DIR__.'/canonical-entry.php';

return static function (
    string $key,
    string $slug,
    string $title,
    string $language,
    array $sourceKeys,
    string $mechanism,
    string $why,
    string $pitfall,
    string $production,
    string $tradeoff,
    array $terms,
) use ($makeCanonicalEntry): array {
    $guided = GuidedLesson::find($key) ?? throw new LogicException("Missing guided lesson {$key}.");
    $checks = [];
    foreach (array_slice($terms, 0, 4) as $term => $meaning) {
        $checks[] = ["What does {$term} mean in the {$title} practice example?", $meaning];
    }
    $answer = implode(' ', [$mechanism, $guided['expected'], $pitfall, $production]);

    return $makeCanonicalEntry($key, $slug, $title, 0, [
        'language' => $language,
        'sourceKeys' => $sourceKeys,
        'mechanism' => $mechanism,
        'why' => $why,
        'pitfall' => $pitfall,
        'production' => $production,
        'tradeoff' => $tradeoff,
        'terms' => $terms,
        'keywords' => array_keys($terms),
        'checks' => $checks,
        'interview' => 'How would you '.lcfirst(rtrim($guided['goal'], '.')).' in the worked example?',
        'answer' => $answer,
    ]);
};
