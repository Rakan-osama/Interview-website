<?php

namespace App\Domain\Curriculum\Catalog;

use RuntimeException;

final class CurriculumCatalog
{
    /** @return array<int, array{track: array, lessons: array}> */
    public function tracks(): array
    {
        $files = glob(database_path('curriculum/tracks/*/manifest.php')) ?: [];
        sort($files, SORT_STRING);
        if ($files === []) {
            throw new RuntimeException('The canonical curriculum catalog is empty.');
        }

        return array_map(function (string $file): array {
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
        }, $files);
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
