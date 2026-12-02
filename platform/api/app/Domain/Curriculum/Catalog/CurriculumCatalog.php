<?php

namespace App\Domain\Curriculum\Catalog;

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

        $orderedTracks = [];
        $assigned = [];
        foreach ($path as [, $tracks]) {
            foreach ($tracks as $key => $specification) {
                $sourceKey = $specification['from'] ?? $key;
                $source = $original[$sourceKey] ?? throw new RuntimeException("Unknown source track {$sourceKey}.");
                $track = [
                    ...$source['track'],
                    ...array_intersect_key($specification, array_flip(['slug', 'title', 'description'])),
                    'legacyKey' => (string) $key,
                    'position' => count($orderedTracks),
                ];
                $trackLessons = array_key_exists('lessons', $specification)
                    ? array_map(fn (string $lessonKey): array => $lessons[$lessonKey], $specification['lessons'])
                    : array_values(array_filter($source['lessons'], fn (array $lesson): bool => ! isset($selected[$lesson['legacyKey']])));
                $trackLessons = $this->addLessons($track, $trackLessons);
                if ($trackLessons === []) {
                    throw new RuntimeException("Track {$key} has no lessons.");
                }
                foreach ($trackLessons as $position => &$lesson) {
                    $lessonKey = $lesson['legacyKey'];
                    if (isset($assigned[$lessonKey])) {
                        throw new RuntimeException("Repeated lesson {$lessonKey} in the learning path.");
                    }
                    $assigned[$lessonKey] = true;
                    $lesson['position'] = $position;
                }
                unset($lesson);
                $orderedTracks[] = ['track' => $track, 'lessons' => $trackLessons];
            }
        }
        if ($missing = array_diff_key($lessons, $assigned)) {
            throw new RuntimeException('Unassigned canonical lessons: '.implode(', ', array_keys($missing)));
        }

        return $this->orderedTracks = $orderedTracks;
    }

    private function addLessons(array $track, array $lessons): array
    {
        $slug = $track['slug'];
        $file = database_path("curriculum/additions/{$slug}.php");
        $additions = is_file($file) ? require $file : [];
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
        return require database_path('curriculum/learning-path.php');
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
