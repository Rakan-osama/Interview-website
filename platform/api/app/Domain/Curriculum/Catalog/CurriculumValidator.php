<?php

namespace App\Domain\Curriculum\Catalog;

use App\Domain\Curriculum\InterviewCoverage;

final class CurriculumValidator
{
    private const REQUIRED_SECTION_IDS = ['core-idea', 'how-it-works', 'worked-example', 'common-mistakes', 'production-use'];

    private const BANNED_PHRASES = [
        'this lesson connects',
        'you are reviewing a production change involving',
        'before releasing a production change, the team must decide',
        'a design can mention %s while leaving the real requirement unresolved',
        'do not name %s as a solution without explaining',
    ];

    public function __construct(private readonly LessonContentCompiler $compiler, private readonly InterviewCoverage $interview) {}

    /** @param LessonDefinition[] $lessons */
    public function validate(array $lessons): void
    {
        $errors = [];
        if ($errors = $this->interview->validate($lessons)) {
            throw new CurriculumValidationException($errors);
        }
        $keys = [];
        $slugs = [];
        $trackPositions = [];
        $positionsByTrack = [];
        $trackKeys = [];
        $trackSlugs = [];
        $trackOrder = [];
        $longParagraphs = [];
        $summariesByTrack = [];
        $knownSourceKeys = array_keys((array) config('curriculum_sources.sources', []));

        foreach ($lessons as $lesson) {
            $prefix = $lesson->legacyKey;
            $compiled = $this->compiler->compile($lesson);
            $content = $compiled['fields']['learning_content'];
            if (preg_match('/^[a-f0-9]{64}$/', (string) ($content['contentHash'] ?? '')) !== 1) {
                $errors[] = "{$prefix}: missing canonical content hash.";
            }

            if (isset($keys[$lesson->legacyKey])) {
                $errors[] = "{$prefix}: duplicate lesson legacy key.";
            }
            $keys[$lesson->legacyKey] = true;
            if (isset($slugs[$lesson->slug])) {
                $errors[] = "{$prefix}: duplicate lesson slug {$lesson->slug}.";
            }
            $slugs[$lesson->slug] = true;
            if (! isset($trackKeys[$lesson->trackLegacyKey])) {
                $trackKeys[$lesson->trackLegacyKey] = true;
                $trackSlug = (string) ($lesson->track['slug'] ?? '');
                $trackPosition = (int) ($lesson->track['position'] ?? -1);
                if (isset($trackSlugs[$trackSlug])) {
                    $errors[] = "{$prefix}: duplicate track slug {$trackSlug}.";
                }
                if (isset($trackOrder[$trackPosition])) {
                    $errors[] = "{$prefix}: duplicate track position {$trackPosition}.";
                }
                $trackSlugs[$trackSlug] = true;
                $trackOrder[$trackPosition] = true;
            }
            $positionKey = $lesson->trackLegacyKey.':'.$lesson->position;
            if (isset($trackPositions[$positionKey])) {
                $errors[] = "{$prefix}: duplicate position {$lesson->position} in track {$lesson->trackLegacyKey}.";
            }
            $trackPositions[$positionKey] = true;
            $positionsByTrack[$lesson->trackLegacyKey][] = $lesson->position;

            foreach (['objective', 'explanation', 'practical_example', 'interview_question', 'model_answer', 'pitfall'] as $field) {
                if (trim((string) ($lesson->fields[$field] ?? '')) === '') {
                    $errors[] = "{$prefix}: missing {$field}.";
                }
            }
            if (count($content['focusPoints'] ?? []) < 4 || count($content['focusPoints'] ?? []) > 6) {
                $errors[] = "{$prefix}: expected four to six focus points.";
            }
            $sectionIds = array_values(array_map(fn (array $section): string => (string) ($section['id'] ?? ''), $content['sections'] ?? []));
            if ($sectionIds !== self::REQUIRED_SECTION_IDS) {
                $errors[] = "{$prefix}: fixed lesson sections are missing or out of order.";
            }
            if (count($content['artifacts'] ?? []) < 1 || count($content['quickChecks'] ?? []) !== 4 || count($content['deepDives'] ?? []) < 1 || count($content['glossary'] ?? []) < 1) {
                $errors[] = "{$prefix}: artifact, four checks, deep dive, and glossary are required.";
            }
            $quickCheckIds = array_map(fn (array $check): string => (string) ($check['id'] ?? ''), $content['quickChecks'] ?? []);
            if (count($quickCheckIds) !== count(array_unique($quickCheckIds)) || in_array('', $quickCheckIds, true)) {
                $errors[] = "{$prefix}: quick-check IDs must be present and unique.";
            }
            foreach ($content['quickChecks'] ?? [] as $check) {
                if (! in_array($check['afterSection'] ?? null, self::REQUIRED_SECTION_IDS, true)) {
                    $errors[] = "{$prefix}: quick check references an unknown section.";
                }
            }
            if (count($lesson->criteria) < 2 || count($lesson->sourceKeys) < 2) {
                $errors[] = "{$prefix}: at least two rubric criteria and two source keys are required.";
            }
            foreach ($lesson->sourceKeys as $sourceKey) {
                if (! in_array($sourceKey, $knownSourceKeys, true)) {
                    $errors[] = "{$prefix}: references unknown source key {$sourceKey}.";
                }
            }

            $visible = $this->visibleParagraphs($content);
            $seen = [];
            foreach ($visible as $paragraph) {
                $normalized = $this->normalize($paragraph);
                if (mb_strlen($normalized) >= 80 && isset($seen[$normalized])) {
                    $errors[] = "{$prefix}: repeats a visible paragraph within the lesson.";
                }
                $seen[$normalized] = true;
                if (mb_strlen($normalized) >= 120) {
                    if (isset($longParagraphs[$normalized]) && $longParagraphs[$normalized] !== $prefix) {
                        $errors[] = "{$prefix}: duplicates a long paragraph from {$longParagraphs[$normalized]}.";
                    }
                    $longParagraphs[$normalized] = $prefix;
                }
            }

            $allText = mb_strtolower(json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            foreach (self::BANNED_PHRASES as $phrase) {
                $phrase = sprintf($phrase, mb_strtolower($lesson->title));
                if (str_contains($allText, $phrase)) {
                    $errors[] = "{$prefix}: contains banned generated boilerplate '{$phrase}'.";
                }
            }
            $trackPrefix = 'in '.mb_strtolower((string) $lesson->track['title']);
            if (substr_count(mb_strtolower((string) ($content['overview']['summary'] ?? '')), $trackPrefix) > 1) {
                $errors[] = "{$prefix}: repeats its track prefix in the summary.";
            }

            $summary = $this->normalize((string) ($content['overview']['summary'] ?? ''));
            foreach ($summariesByTrack[$lesson->trackLegacyKey] ?? [] as [$otherKey, $otherSummary]) {
                if ($this->tokenSimilarity($summary, $otherSummary) > 0.92) {
                    $errors[] = "{$prefix}: summary is too similar to {$otherKey}.";
                }
            }
            $summariesByTrack[$lesson->trackLegacyKey][] = [$prefix, $summary];
        }

        foreach ($positionsByTrack as $trackKey => $positions) {
            sort($positions, SORT_NUMERIC);
            if ($positions !== range(0, count($positions) - 1)) {
                $errors[] = "{$trackKey}: lesson positions must be contiguous and start at zero.";
            }
        }

        if ($errors !== []) {
            throw new CurriculumValidationException(array_values(array_unique($errors)));
        }
    }

    private function visibleParagraphs(array $content): array
    {
        $paragraphs = [
            (string) ($content['overview']['summary'] ?? ''),
            (string) ($content['overview']['whyItMatters'] ?? ''),
            (string) ($content['overview']['learningOutcome'] ?? ''),
        ];
        foreach ($content['focusPoints'] ?? [] as $point) {
            $paragraphs[] = (string) ($point['explanation'] ?? '');
        }
        foreach ($content['sections'] ?? [] as $section) {
            array_push($paragraphs, ...(array) ($section['paragraphs'] ?? []));
            array_push($paragraphs, ...(array) ($section['bullets'] ?? []));
        }
        foreach ($content['deepDives'] ?? [] as $deepDive) {
            array_push($paragraphs, ...(array) ($deepDive['paragraphs'] ?? []));
            array_push($paragraphs, ...(array) ($deepDive['tradeOffs'] ?? []));
        }

        return array_values(array_filter(array_map('strval', $paragraphs), fn (string $value): bool => trim($value) !== ''));
    }

    private function normalize(string $value): string
    {
        return trim(preg_replace('/[^a-z0-9]+/i', ' ', mb_strtolower($value)) ?? '');
    }

    private function tokenSimilarity(string $left, string $right): float
    {
        $a = array_values(array_unique(array_filter(explode(' ', $left))));
        $b = array_values(array_unique(array_filter(explode(' ', $right))));
        $union = array_unique([...$a, ...$b]);

        return $union === [] ? 0.0 : count(array_intersect($a, $b)) / count($union);
    }
}
