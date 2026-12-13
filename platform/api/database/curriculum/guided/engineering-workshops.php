<?php

use App\Domain\Curriculum\FocusedDesign;

$lessons = [];
$cases = [];
foreach (glob(dirname(__DIR__).'/workshops/*.php') as $file) {
    $batch = require $file;
    if (array_intersect_key($cases, $batch)) {
        throw new LogicException("Duplicate workshop key in {$file}");
    }
    $cases += $batch;
}
foreach ($cases as $key => $case) {
    $slug = explode(':', $key)[1];
    $sources = array_map(fn ($key) => array_intersect_key(config('curriculum_sources.sources.'.$key), array_flip(['title','url'])), $case['sources']);
    $rows = $case['questions'];
    $questions = [];
    foreach ($rows as $i => [$prompt, $direct, $reason]) {
        [$follow, $claim, $explanation] = $rows[($i + 1) % count($rows)];
        $questions[] = [
            'slug' => $slug.'-'.($i + 1), 'title' => $case['title'],
            'type' => in_array($i, [2,4], true) ? 'artifact_analysis' : 'short_answer',
            'difficulty' => ['junior','mid-level','mid-level','senior','senior','advanced'][$i],
            'prompt' => $prompt, 'context' => $case['context'],
            'artifact' => ['kind' => 'case evidence', 'language' => 'text', 'content' => $case['artifact']],
            'answer' => ['direct' => $direct, 'reasoning' => $reason, 'detailed' => $direct.' '.$reason,
                'commonMistake' => $case['mistake'], 'followUp' => $follow, 'guidance' => $claim.' '.$explanation],
            'weight' => [10,15,15,20,20,20][$i], 'rubric' => FocusedDesign::rubric([$direct, $reason]),
        ];
    }
    $lessons[$key] = [
        'intro' => $case['definition'], 'goal' => $rows[2][0], 'starter' => $case['context']."\n".$case['artifact'],
        'steps' => [$rows[0][2], $rows[1][2], $rows[3][2]], 'expected' => $rows[2][1].' '.$rows[2][2],
        'solution' => $rows[3][1].' '.$rows[3][2], 'hint' => $case['mistake'], 'checks' => '',
        'exercise' => ['kind' => 'artifact', 'label' => $case['title'], 'verification' => [$rows[4][1], $rows[5][2]]],
        'sources' => $sources, 'questions' => $questions, 'examVersion' => 5, 'practiceReviewed' => true, 'questionFormat' => 'written-case',
        'teaching' => [
            'sections' => array_map(fn ($r) => ['title' => $r[0], 'text' => $r[1].' '.$r[2]], [$rows[0],$rows[1],$rows[3]]),
            'examples' => [
                ['title' => $rows[2][0], 'code' => $case['context']."\n".$case['artifact'], 'expected' => $rows[2][1], 'walkthrough' => $rows[2][2], 'language' => 'text', 'runnable' => false],
                ['title' => $rows[4][0], 'code' => $case['experiment'], 'expected' => $rows[4][1], 'walkthrough' => $rows[4][2], 'language' => 'text', 'runnable' => false],
            ],
        ],
    ];
}

return $lessons;
