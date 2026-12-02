<?php

use App\Domain\Curriculum\GuidedLesson;

return static function (string $key, string $slug, string $title, int $position, array $notes): array {
    $guided = GuidedLesson::find($key) ?? throw new LogicException("A guided exercise is required for {$key}.");
    $stages = [
        'core-idea' => ['The core idea', 'explanation', 'core', [$notes['mechanism']]],
        'how-it-works' => ['How it works', 'mechanism', 'core', $guided['steps']],
        'worked-example' => ['Worked example', 'example', 'applied', [$guided['expected']]],
        'common-mistakes' => ['Common mistakes', 'warning', 'applied', [$notes['pitfall']]],
        'production-use' => ['Production use', 'production', 'production', [$notes['production']]],
    ];
    $sections = [];
    foreach ($stages as $id => [$heading, $kind, $level, $paragraphs]) {
        $sections[] = ['id' => $id, 'title' => $heading, 'kind' => $kind, 'level' => $level, 'paragraphs' => $paragraphs, 'bullets' => [], 'relatedQuestionSlugs' => []];
    }
    $checks = [];
    foreach ($notes['checks'] as $index => [$question, $answer]) {
        $checks[] = ['id' => 'check-'.($index + 1), 'afterSection' => array_keys($stages)[$index], 'question' => $question, 'answer' => $answer, 'relatedQuestionSlugs' => []];
    }
    $glossary = [];
    $focusPoints = [];
    $criteria = [];
    foreach ($notes['terms'] as $term => $description) {
        $glossary[] = ['term' => $term, 'definition' => $description];
        $focusPoints[] = ['id' => 'focus-'.count($focusPoints), 'title' => $term, 'explanation' => $description, 'relatedQuestionSlugs' => []];
        $criteria[] = ['label' => $term, 'description' => $description, 'terms' => [$term], 'evidenceGroups' => [[$term]], 'weight' => 25];
    }

    return [
        'legacyKey' => $key, 'slug' => $slug, 'title' => $title, 'position' => $position,
        'fields' => [
            'objective' => $guided['goal'], 'explanation' => $guided['intro'], 'plain_explanation' => $guided['intro'],
            'interview_question' => $notes['interview'], 'model_answer' => $notes['answer'], 'practical_example' => $guided['expected'],
            'common_mistake' => $notes['pitfall'], 'pitfall' => $notes['pitfall'], 'reference_solution' => $notes['answer'],
        ],
        'content' => [
            'readingMinutes' => 8, 'topicKeywords' => $notes['keywords'], 'brief' => $guided['intro'], 'definition' => $notes['mechanism'],
            'overview' => ['summary' => $guided['intro'], 'whyItMatters' => $notes['why'], 'learningOutcome' => $guided['goal']],
            'focusPoints' => $focusPoints, 'sections' => $sections,
            'workedExample' => ['title' => $title, 'scenario' => $notes['mechanism'], 'input' => $guided['starter'], 'decision' => $guided['hint'], 'outcome' => $guided['expected'], 'explanation' => $guided['intro']],
            'artifacts' => [[
                'kind' => $guided['exercise']['kind'] ?? 'code', 'language' => $notes['language'], 'label' => $title,
                'purpose' => $guided['goal'], 'assumptions' => [], 'content' => $guided['starter'], 'walkthrough' => $guided['steps'],
                'expectedResult' => $guided['expected'], 'relatedQuestionSlugs' => [],
            ]],
            'quickChecks' => $checks, 'deepDives' => [['id' => 'tradeoff', 'title' => 'Trade-offs', 'paragraphs' => [$notes['tradeoff']], 'tradeOffs' => [], 'relatedQuestionSlugs' => []]],
            'glossary' => $glossary,
        ],
        'criteria' => $criteria,
        'sourceKeys' => $notes['sourceKeys'],
    ];
};
