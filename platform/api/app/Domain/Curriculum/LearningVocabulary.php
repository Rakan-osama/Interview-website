<?php

namespace App\Domain\Curriculum;

final class LearningVocabulary
{
    public static function for(string $key, string $title, array $existing): array
    {
        $terms = array_values(array_filter($existing, fn ($item) => ! preg_match('/Evidence vocabulary:|Required evidence:|with concrete evidence|connect that evidence|in this scenario/i', $item['definition'])));
        if ($terms) {
            return $terms;
        }
        foreach (AuthoredConcepts::definitions() as $slug => [$owner, $definition]) {
            if ($owner === $key) {
                $terms[] = ['term' => str_replace('-', ' ', $slug), 'definition' => $definition];
            }
        }
        if (! $terms) {
            $terms[] = ['term' => $title, 'definition' => GuidedLesson::find($key)['intro']];
        }

        return $terms;
    }
}
