<?php

use App\Domain\Curriculum\FocusedDesign;
use App\Domain\Curriculum\GuidedLesson;

$designs = require dirname(__DIR__).'/focused-design-exam-cases.php';
$lessons = [];
foreach ($designs as $slug => $design) {
    $questions = [];
    $weights = $slug === 'design-patterns-7' ? [11, 7] : [15, 20];
    foreach ($design['choices'] as [$coverage, $title, $artifact, $prompt, $correct, $reason, $wrong1, $why1, $wrong2, $why2]) {
        $questions[] = GuidedLesson::choice($prompt, ['kind' => 'code review', 'language' => 'text', 'content' => $artifact], [
            [$correct, true, $reason], [$wrong1, false, $why1], [$wrong2, false, $why2],
        ], $reason) + ['title' => $title, 'difficulty' => 'applied', 'weight' => $weights[0], 'coverage' => $coverage];
    }
    foreach ($design['written'] as $index => [$coverage, $title, $artifact, $prompt, $rubric]) {
        $questions[] = GuidedLesson::question($index === 0 ? 'artifact_analysis' : 'short_answer',
            $prompt, ['kind' => 'code review', 'language' => 'text', 'content' => $artifact], implode(' ', $rubric))
            + [
                'title' => $title, 'difficulty' => 'production', 'weight' => $weights[1],
                'coverage' => $coverage, 'rubric' => FocusedDesign::rubric($rubric),
            ];
    }

    $intro = $design['intro'];
    $sources = array_map(fn (string $key): array => array_intersect_key(
        config('curriculum_sources.sources.'.$key), ['title' => true, 'url' => true],
    ), $design['sources']);
    $terms = $design['terms'];
    $lessons['track-exam:'.$slug] = [
        'intro' => $intro, 'goal' => 'Complete the cumulative interview exam for this track.',
        'starter' => 'Read each scenario and identify the behavior the caller needs.',
        'solution' => 'Practice an interview response by naming the owned decision, explaining the mechanism and giving a concrete verification case.',
        'expected' => 'Each answer should connect the design choice to evidence from its scenario.',
        'hint' => 'Trace the input, decision, observable result, and rejected case.',
        'steps' => ['Read the scenario before answering.', 'Use the supplied code or constraints to justify the result.',
            'Describe a check that would prove the proposed behavior.'],
        'checks' => '', 'exercise' => ['kind' => 'artifact', 'label' => 'Exam preparation',
            'verification' => ['Give an expected observable result.', 'Name a test for an invalid or competing case.']],
        'sources' => $sources, 'questions' => $questions, 'examVersion' => $slug === 'design-patterns-7' ? 9 : 8,
        'trackExam' => [
            'sourceKeys' => $design['sources'], 'terms' => $terms, 'mechanism' => implode(' ', array_values($terms)),
            'why' => 'Apply and compare the concepts listed below in an unfamiliar case.',
            'pitfall' => 'A pattern or principle name alone gives the reviewer no evidence about the design.',
            'production' => 'Describe where you would verify the proposed behavior before releasing the change.',
            'tradeoff' => 'Choose a boundary that earns its cost under the scenario constraints.',
        ],
    ];
}

return $lessons;
