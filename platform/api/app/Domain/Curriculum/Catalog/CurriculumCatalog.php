<?php

namespace App\Domain\Curriculum\Catalog;

use App\Domain\Curriculum\FoundationLessons;
use App\Domain\Curriculum\FocusedDesign;
use App\Domain\Curriculum\GuidedLesson;
use RuntimeException;

final class CurriculumCatalog
{
    private ?array $orderedTracks = null;

    private array $sectionByTrack = [];

    /** @return array<int, array{track: array, lessons: array}> */
    public function tracks(): array
    {
        if ($this->orderedTracks !== null) {
            return $this->orderedTracks;
        }

        $original = [];
        $lessons = [];
        foreach ($this->manifestFiles() as $file) {
            $definition = $this->readManifest($file);
            $original[$definition['track']['legacyKey']] = $definition;
            foreach ($definition['lessons'] as $lesson) {
                $key = $lesson['legacyKey'];
                if (isset($lessons[$key])) {
                    throw new RuntimeException("Duplicate canonical lesson {$key}.");
                }
                $lessons[$key] = $lesson;
            }
        }

        $path = $this->learningPath();
        $additions = [];
        foreach ($path as [, $tracks]) {
            foreach ($tracks as $key => $specification) {
                $slug = $specification['slug'] ?? $original[$specification['from'] ?? $key]['track']['slug'];
                $file = database_path("curriculum/additions/{$slug}.php");
                $additions[$slug] = is_file($file) ? (static fn ($path) => require $path)($file) : [];
                foreach ($additions[$slug] as $addition) {
                    $lessons[$addition['legacyKey']] = $addition;
                }
            }
        }
        $selected = [];
        foreach ($path as [, $tracks]) {
            foreach ($tracks as $specification) {
                foreach ($specification['lessons'] ?? [] as $key) {
                    if (! isset($lessons[$key]) || isset($selected[$key])) {
                        throw new RuntimeException("Unknown or multiply assigned lesson {$key} in the learning path.");
                    }
                    $selected[$key] = true;
                }
            }
        }

        $outcomes = config('track_outcomes');
        $orderedTracks = [];
        $assigned = [];
        foreach ($path as [, $tracks]) {
            foreach ($tracks as $key => $specification) {
                $sourceKey = $specification['from'] ?? $key;
                $source = $original[$sourceKey] ?? throw new RuntimeException("Unknown source track {$sourceKey}.");
                $track = [
                    ...$source['track'],
                    ...array_intersect_key($specification, array_flip(['slug', 'title', 'description'])),
                    'description' => $outcomes[$key] ?? $specification['description'] ?? $source['track']['description'],
                    'legacyKey' => (string) $key,
                    'position' => count($orderedTracks),
                ];
                $trackLessons = array_key_exists('lessons', $specification)
                    ? array_map(fn (string $lessonKey): array => $lessons[$lessonKey], $specification['lessons'])
                    : array_values(array_filter($source['lessons'], fn (array $lesson): bool => ! array_key_exists($lesson['legacyKey'], $selected + FocusedDesign::retirements())));
                $trackLessons = $this->addLessons($track, $trackLessons, $additions[$track['slug']], $selected);
                if ($trackLessons === []) {
                    throw new RuntimeException("Track {$key} has no lessons.");
                }
                foreach ($trackLessons as $position => &$lesson) {
                    $lessonKey = $lesson['legacyKey'];
                    if (isset($assigned[$lessonKey])) {
                        throw new RuntimeException("Repeated lesson {$lessonKey} in the learning path.");
                    }
                    $assigned[$lessonKey] = true;
                    $lesson = $this->focusedLesson($lesson);
                    $lesson['position'] = $position;
                }
                unset($lesson);
                $orderedTracks[] = ['track' => $track, 'lessons' => $trackLessons];
            }
        }
        if ($missing = array_diff_key($lessons, $assigned, FocusedDesign::retirements())) {
            throw new RuntimeException('Unassigned canonical lessons: '.implode(', ', array_keys($missing)));
        }

        return $this->orderedTracks = $orderedTracks;
    }

    private function addLessons(array $track, array $lessons, array $authored, array $selected): array
    {
        $slug = $track['slug'];
        $excluded = $selected + FocusedDesign::retirements();
        $additions = array_filter([...$authored, ...FoundationLessons::entriesFor($slug)],
            fn (array $entry): bool => ! array_key_exists($entry['legacyKey'], $excluded));
        $examKey = 'track-exam:'.$slug;
        if ($exam = GuidedLesson::find($examKey)['trackExam'] ?? null) {
            $entry = require database_path('curriculum/guided/support/lesson-addition.php');
            $additions[] = $entry(
                $examKey, $slug.'-exam', $track['title'].' Exam', 'text',
                $exam['sourceKeys'], $exam['mechanism'], $exam['why'], $exam['pitfall'],
                $exam['production'], $exam['tradeoff'], $exam['terms'],
            );
        }
        foreach ($additions as $addition) {
            $before = $addition['before'] ?? null;
            if ($before === null) {
                $lessons[] = $addition;

                continue;
            }
            $position = array_search($before, array_column($lessons, 'legacyKey'), true);
            if ($position === false) {
                throw new RuntimeException("Unknown insertion point {$before} in {$slug}.");
            }
            unset($addition['before']);
            array_splice($lessons, $position, 0, [$addition]);
        }

        return $lessons;
    }

    private function focusedLesson(array $lesson): array
    {
        $topic = FocusedDesign::topic($lesson['legacyKey']);
        if (! $topic) {
            return $lesson;
        }

        $lesson['title'] = $topic['title'];
        $answer = implode(' ', [$topic['interview'][2], $topic['definition'], $topic['sections'][0][1], $topic['examples'][0][3]]);
        $lesson['fields'] = array_replace($lesson['fields'], [
            'objective' => $topic['review'][0],
            'explanation' => $topic['definition'], 'plain_explanation' => $topic['definition'],
            'interview_question' => $topic['interview'][1], 'model_answer' => $answer,
            'reference_solution' => $answer, 'pitfall' => $topic['sections'][2][1],
            'common_mistake' => $topic['sections'][2][1], 'practical_example' => $topic['examples'][0][3],
            'code' => "<?php\n".$topic['examples'][0][1],
        ]);
        $lesson['content']['overview']['summary'] = $topic['definition'];
        $lesson['content']['overview']['whyItMatters'] = $topic['examples'][0][3];
        $lesson['content']['overview']['learningOutcome'] = $lesson['fields']['objective'];
        $lesson['content']['definition'] = $topic['definition'];
        $lesson['content']['brief'] = $topic['definition'];
        [, $question, $failure, $verification] = $topic['review'];
        $lesson['content']['guidedQuestions'] = [
            ['question' => $topic['interview'][1], 'answer' => $topic['interview'][2]],
            ['question' => $question, 'answer' => $failure.' '.$verification],
        ];
        $lesson['content']['production']['failure'] = $failure;
        $lesson['content']['production']['verification'] = [$verification];
        $lesson['content']['verificationChecklist'] = [$verification];
        $lesson['content']['readingMinutes'] = 10;
        foreach ($lesson['content']['sections'] as $index => &$section) {
            $section['paragraphs'] = [match ($index) {
                0, 1, 3 => $topic['sections'][$index === 3 ? 2 : $index][1],
                2 => $topic['examples'][1][3],
                default => $topic['practice'][2][2],
            }];
            $section['bullets'] = [];
        }
        unset($section);
        $lesson['content']['artifacts'] = array_map(fn (array $sample): array => [
            'kind' => 'code', 'language' => 'php', 'label' => $sample[0], 'purpose' => $sample[3],
            'assumptions' => [], 'content' => "<?php\n".$sample[1],
            'walkthrough' => [$sample[3], $topic['sections'][1][1], 'Run the example and verify the output.'],
            'expectedResult' => $sample[2], 'relatedQuestionSlugs' => [],
        ], $topic['examples']);

        return $lesson;
    }

    public function sectionFor(string $trackKey): ?array
    {
        if ($this->sectionByTrack === []) {
            $position = 0;
            foreach ($this->learningPath() as $slug => [$title, $tracks]) {
                foreach (array_keys($tracks) as $key) {
                    $this->sectionByTrack[$key] = ['slug' => $slug, 'title' => $title, 'position' => $position];
                }
                $position++;
            }
        }

        return $this->sectionByTrack[$trackKey] ?? null;
    }

    public function originalTrackKey(string $slug): ?string
    {
        $file = $this->originalManifest($slug);

        return $file ? (string) (require $file)['track']['legacyKey'] : null;
    }

    public function originalLessonKey(string $trackSlug, string $lessonSlug): ?string
    {
        $file = $this->originalManifest($trackSlug);
        if ($file !== null) {
            foreach ($this->readManifest($file)['lessons'] as $lesson) {
                if ($lesson['slug'] === $lessonSlug) {
                    return $lesson['legacyKey'];
                }
            }
        }

        return null;
    }

    private function originalManifest(string $slug): ?string
    {
        foreach ($this->manifestFiles() as $file) {
            if ((require $file)['track']['slug'] === $slug) {
                return $file;
            }
        }

        return null;
    }

    private function learningPath(): array
    {
        $path = require database_path('curriculum/learning-path.php');
        $order = ['php', 'oop', 'solid', 'problem-solving', 'computing', 'sql', 'apis', 'laravel', 'patterns', 'security', 'system-design', 'delivery', 'feature-design', 'commerce', 'engineering-practice'];

        return array_replace(array_fill_keys($order, null), $path);
    }

    private function manifestFiles(): array
    {
        $files = glob(database_path('curriculum/tracks/*/manifest.php')) ?: [];
        sort($files, SORT_STRING);
        if ($files === []) {
            throw new RuntimeException('The canonical curriculum catalog is empty.');
        }

        return $files;
    }

    private function readManifest(string $file): array
    {
        $definition = require $file;
        if (! is_array($definition) || ! isset($definition['track'], $definition['lessons'])) {
            throw new RuntimeException("Invalid curriculum catalog file: {$file}");
        }

        $directory = dirname($file);
        $definition['lessons'] = array_map(function (array $reference) use ($directory, $file): array {
            if (! isset($reference['legacyKey'], $reference['file'])) {
                throw new RuntimeException("Invalid lesson reference in {$file}");
            }
            $lessonFile = $directory.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, (string) $reference['file']);
            if (! is_file($lessonFile)) {
                throw new RuntimeException("Missing canonical lesson file: {$lessonFile}");
            }
            $lesson = require $lessonFile;
            if (! is_array($lesson) || ($lesson['legacyKey'] ?? null) !== $reference['legacyKey']) {
                throw new RuntimeException("Lesson reference does not match {$lessonFile}");
            }
            if (preg_match('/Case \d+$/', $lesson['title'])) {
                $goal = GuidedLesson::find($lesson['legacyKey'])['goal'] ?? null;
                if ($goal) {
                    $oldTitle = $lesson['title'];
                    $lesson['title'] = rtrim($goal, '.');
                    $replace = static function (mixed $value) use (&$replace, $oldTitle, $lesson): mixed {
                        return is_array($value) ? array_map($replace, $value)
                            : (is_string($value) ? str_replace($oldTitle, $lesson['title'], $value) : $value);
                    };
                    foreach (['content', 'fields'] as $field) {
                        $lesson[$field] = $replace($lesson[$field]);
                    }
                }
            }

            return $lesson;
        }, $definition['lessons']);

        return $definition;
    }

    /** @return LessonDefinition[] */
    public function lessons(): array
    {
        $lessons = [];
        foreach ($this->tracks() as $trackDefinition) {
            foreach ($trackDefinition['lessons'] as $lesson) {
                $lessons[] = LessonDefinition::fromArray($trackDefinition['track'], $lesson);
            }
        }

        return $lessons;
    }
}
