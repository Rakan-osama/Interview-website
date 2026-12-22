<?php

namespace App\Support;

use App\Models\Lesson;
use App\Models\QuestionVariant;
use RuntimeException;

final class PracticeIdeas
{
    public readonly array $lessons;
    private array $archived = [];
    private array $variants = [];

    public function __construct()
    {
        $catalog = json_decode(file_get_contents(database_path('content/practice-ideas.json')), true, flags: JSON_THROW_ON_ERROR);
        if ($catalog['version'] !== 2) {
            throw new RuntimeException('Unsupported practice catalog version');
        }
        $this->lessons = $catalog['lessons'];
        $seen = [];
        foreach ($this->lessons as $lesson => $entry) {
            foreach ($entry['open'] as $key) {
                if (isset($seen[$key]) || !preg_match('/^[lv]:.+$/D', $key)) {
                    throw new RuntimeException("Invalid or repeated practice key $key");
                }
                $seen[$key] = true;
            }
            $duplicates = array_column($entry['merges'], 'duplicate');
            foreach ($entry['merges'] as $merge) {
                $key = $merge['duplicate'];
                if (blank($merge['reason'] ?? null) || isset($this->archived[$key])
                    || !in_array($key, $entry['open'], true)
                    || !in_array($merge['keep'], $entry['open'], true)
                    || in_array($merge['keep'], $duplicates, true)) {
                    throw new RuntimeException("Invalid practice merge for $lesson ($key)");
                }
                $this->archived[$key] = true;
                if (str_starts_with($key, 'v:')) {
                    $this->variants[$lesson][] = substr($key, 2);
                }
            }
        }
    }

    /** Only open questions enter this inventory. Similarity is advisory. */
    public function validateLesson(string $lesson, array $prompts): array
    {
        $reviewed = $this->lessons[$lesson]['open'] ?? [];
        $missing = array_diff(array_keys($prompts), $reviewed);
        $stale = array_diff($reviewed, array_keys($prompts));
        if ($missing || $stale) {
            throw new RuntimeException("Practice catalog mismatch for $lesson ".implode(', ', [...$missing, ...$stale]));
        }

        $warnings = [];
        $published = [];
        foreach ($prompts as $key => $prompt) {
            if (isset($this->archived[$key])) {
                continue;
            }
            $text = mb_strtolower(explode("\n", trim($prompt))[0]);
            $words = array_unique(preg_split('/[^\pL\pN]+/u', $text, flags: PREG_SPLIT_NO_EMPTY));
            if (!$words) {
                throw new RuntimeException("Missing practice prompt $key in $lesson");
            }
            foreach ($published as $other => $tokens) {
                if (count(array_intersect($words, $tokens)) / max(count($words), count($tokens)) >= 0.8) {
                    $warnings[] = "Review similar prompts in $lesson ($other and $key)";
                }
            }
            $published[$key] = $words;
        }

        return $warnings;
    }

    public function archivedVariants(?Lesson $lesson = null): array
    {
        return $lesson && isset($this->lessons[$lesson->source_key])
            ? ($this->variants[$lesson->source_key] ?? [])
            : array_merge(...array_values($this->variants));
    }

    public function archived(Lesson $lesson, ?QuestionVariant $variant = null): bool
    {
        return $variant
            ? isset($this->archived['v:'.$variant->source_key]) && !$variant->question->type->isChoice()
            : isset($this->archived['l:'.$lesson->source_key]);
    }
}
