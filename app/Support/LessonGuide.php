<?php

namespace App\Support;

use InvalidArgumentException;

final class LessonGuide
{
    public static function publish(string $slug, ?string $key, array $content): array
    {
        if (!$key || !preg_match('/^[a-z0-9-]+$/D', $slug)) {
            return $content;
        }

        $file = database_path("content/guides/$slug.json");
        if (!is_file($file)) {
            return $content;
        }

        $guide = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);

        return self::merge($content, $guide, $key);
    }

    public static function merge(array $content, array $guide, string $key): array
    {
        $original = $content['artifacts'][0] ?? [];
        if (($guide['source'] ?? null) !== $key || empty($original['content'])
            || count($guide['examples'] ?? []) < 3 || count($guide['checks'] ?? []) < 2
            || empty($guide['points']) || empty($guide['related']) || empty($guide['ready'])) {
            throw new InvalidArgumentException("Incomplete or mismatched guide for $key");
        }

        $examples = [];
        foreach ($guide['examples'] as $index => $example) {
            if (!$index) {
                // Keep the original source, result and language for existing practice links.
                $example = array_replace($original, $example, array_intersect_key($original,
                    array_flip(['content', 'language', 'expectedResult'])));
            }
            $id = $example['id'] ?? '';
            if (!preg_match('/^[a-z0-9-]+$/D', $id) || isset($examples[$id])
                || blank($example['label'] ?? '') || blank($example['content'] ?? '')
                || count($example['walkthrough'] ?? []) < 2 || blank($example['expectedResult'] ?? '')
                || !in_array($example['run'] ?? '', ['php', 'guided', 'sql'], true)) {
                throw new InvalidArgumentException("Invalid example $id for $key");
            }
            $examples[$id] = $example;
        }
        unset($guide['examples']);
        $content['guide'] = $guide;
        $content['artifacts'] = array_values($examples);

        return $content;
    }
}
