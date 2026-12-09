<?php

namespace App\Domain\Curriculum;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\Catalog\LessonDefinition;
use Illuminate\Support\Str;

final class InterviewCoverage
{
    public const LEVELS = ['junior', 'mid-level', 'senior'];

    private const GENERIC_HEADINGS = ['Reason through the mechanism', 'Verify the result', 'Core idea', 'How it works'];

    private ?array $owners = null;

    private ?array $trackLessons = null;

    private ?array $authored = null;

    private ?array $pathLevels = null;

    private ?array $archives = null;

    public function __construct(private readonly CurriculumCatalog $catalog) {}

    public function topics(LessonDefinition $lesson): array
    {
        $key = $lesson->legacyKey;
        if (str_starts_with($key, 'track-exam:')) {
            return [];
        }

        $guided = GuidedLesson::find($key) ?? [];
        $level = $this->level($lesson);
        $source = $lesson->sourceKeys[0];
        $authored = $this->authored()[$key] ?? [];
        $rows = [
            'core' => [$lesson->title, $level, $source, $guided['intro'] ?? $lesson->content['definition']],
        ];
        if ($goal = $guided['goal'] ?? null) {
            $rows['apply'] = ['Practice: '.$this->practiceTitle($guided, $lesson->title), $level, $source, $goal, [], null, null, null, true];
        }
        if (! FocusedDesign::topic($key)) {
            foreach ($guided['teaching']['sections'] ?? [] as $section) {
                $title = trim($section['title']);
                if (! in_array($title, self::GENERIC_HEADINGS, true) && $title !== $lesson->title
                    && trim($section['text']) !== trim($rows['core'][3])) {
                    $rows['learn-'.Str::slug($title)] = [$title, $level, $source, $section['text']];
                }
            }
        }

        $topics = [];
        foreach (($rows + $authored) as $slug => $row) {
            [$title, $requiredFrom, $sourceKey, $summary] = $row;
            $reading = config("curriculum_sources.sources.{$sourceKey}");
            $topic = [
                'id' => self::id($key, $slug), 'title' => $title, 'level' => $requiredFrom, 'summary' => trim($summary),
                'sourceKey' => $sourceKey, 'source' => [
                    'title' => $reading['title'], 'url' => $reading['url'],
                    'version' => $reading['version'], 'locator' => $reading['section'],
                ],
            ];
            if ($details = $row[4] ?? []) {
                $topic['details'] = $details;
            }
            if ($target = $row[5] ?? null) {
                $topic['related'] = $this->destination($target[0], $target[1]);
            }
            if ($table = $row[6] ?? null) {
                $topic['table'] = $table;
            }
            if ($example = $row[7] ?? null) {
                $topic['example'] = $example;
            }
            if ($row[8] ?? false) {
                $topic['practice'] = true;
            }
            $topics[] = $topic;
        }

        return $topics;
    }

    public function examTopics(LessonDefinition $exam): array
    {
        if (! str_starts_with($exam->legacyKey, 'track-exam:')) {
            return [];
        }
        $this->indexLessons();

        return array_map(fn (string $key): array => $this->destination($key, 'core'), $this->trackLessons[$exam->trackLegacyKey]);
    }

    public static function headings(?array $content): array
    {
        return array_map(
            static fn (array $topic): array => array_intersect_key($topic, array_flip(['id', 'title', 'level'])),
            $content['interviewTopics'] ?? [],
        );
    }

    public function archivedTopic(string $key): ?array
    {
        $this->archives ??= require database_path('curriculum/interview-archives.php');
        $target = $this->archives[$key] ?? null;

        return $target ? $this->destination(...$target) : null;
    }

    public function validate(array $lessons): array
    {
        $errors = [];
        $this->indexLessons();
        $archives = $this->archives ??= require database_path('curriculum/interview-archives.php');
        if (array_diff_key(FocusedDesign::retirements(), $archives) || array_diff_key($archives, FocusedDesign::retirements())) {
            $errors[] = 'The interview coverage review must account for every retired lesson.';
        }
        foreach ($archives as $old => [$owner, $slug]) {
            if (! $this->hasDestination($owner, $slug)) {
                $errors[] = "{$old}: retired topic has no active interview checklist destination.";
            }
        }
        $required = require database_path('curriculum/interview-required.php');
        foreach ($required as $owner => $slugs) {
            foreach ($slugs as $slug) {
                if (! $this->hasDestination((string) $owner, $slug)) {
                    $errors[] = "{$owner}/{$slug}: required interview topic is missing from the active syllabus.";
                }
            }
        }
        $sources = config('curriculum_sources.sources');
        foreach ($this->authored() as $owner => $topics) {
            if (! isset($this->owners[$owner])) {
                $errors[] = "{$owner}: interview topics have no active owner.";
            }
            foreach ($topics as $slug => [$title, $level, $source, $summary, $details, $target]) {
                if (Str::slug($slug) !== $slug || in_array($slug, ['core', 'apply'], true) || str_starts_with($slug, 'learn-')
                    || trim($title) === '' || trim($summary) === '' || ! in_array($level, self::LEVELS, true)) {
                    $errors[] = "{$owner}/{$slug}: invalid interview topic.";
                }
                if (! isset($sources[$source]) || empty($sources[$source]['version']) || empty($sources[$source]['section'])
                    || ! str_starts_with($sources[$source]['url'], 'https://')) {
                    $errors[] = "{$owner}/{$slug}: interview topic needs a source, version, and section.";
                }
                if ($target && ! $this->hasDestination(...$target)) {
                    $errors[] = "{$owner}/{$slug}: related interview topic has no active destination.";
                }
            }
        }
        if ($errors) {
            return $errors;
        }

        $ids = [];
        foreach ($lessons as $lesson) {
            if (str_starts_with($lesson->legacyKey, 'track-exam:')) {
                if ($this->examTopics($lesson) === []) {
                    $errors[] = "{$lesson->legacyKey}: no track checklist topics to review.";
                }
                continue;
            }
            $topics = $this->topics($lesson);
            $topicIds = array_column($topics, 'id');
            if (! in_array(self::id($lesson->legacyKey, 'core'), $topicIds, true)
                || ! in_array(self::id($lesson->legacyKey, 'apply'), $topicIds, true)) {
                $errors[] = "{$lesson->legacyKey}: expected a teaching and an applied interview point.";
            }
            foreach ($topics as $topic) {
                if (isset($ids[$topic['id']]) || $topic['summary'] === '') {
                    $errors[] = "{$topic['id']}: duplicate ID or missing interview study point.";
                }
                $ids[$topic['id']] = true;
            }
        }

        return $errors;
    }

    private function level(LessonDefinition $lesson): string
    {
        if ($this->pathLevels === null) {
            $this->pathLevels = [];
            $paths = require database_path('curriculum/backend-paths.php');
            foreach (self::LEVELS as $level) {
                foreach ($paths[$level.'-backend']['modules'] as [, $keys]) {
                    foreach ($keys as $key) {
                        $this->pathLevels[$key] ??= $level;
                    }
                }
            }
        }
        $section = $this->catalog->sectionFor($lesson->trackLegacyKey)['slug'] ?? '';

        return $this->pathLevels[$lesson->legacyKey] ?? (in_array($section, ['php', 'oop', 'sql', 'apis', 'laravel', 'problem-solving'], true)
            && $lesson->position < 4 ? 'junior' : 'mid-level');
    }

    private function authored(): array
    {
        if ($this->authored === null) {
            $rows = array_replace_recursive(
                require database_path('curriculum/interview-oop.php'),
                require database_path('curriculum/interview-patterns.php'),
            );
            foreach (require database_path('curriculum/interview-syllabus.php') as $key => $row) {
                $slug = array_shift($row);
                $rows[$key][$slug] = $row;
            }
            foreach ($rows as &$topics) {
                $topics = array_map(static fn (array $row): array => $row + [4 => [], 5 => null], $topics);
            }
            unset($topics);
            $this->authored = $rows;
        }

        return $this->authored;
    }

    private function indexLessons(): void
    {
        if ($this->owners !== null) {
            return;
        }
        $this->owners = $this->trackLessons = [];
        foreach ($this->catalog->tracks() as $entry) {
            foreach ($entry['lessons'] as $lesson) {
                $key = $lesson['legacyKey'];
                if (! str_starts_with($key, 'track-exam:')) {
                    $this->owners[$key] = [$entry['track']['slug'], $lesson['slug'], $lesson['title']];
                    $this->trackLessons[$entry['track']['legacyKey']][] = $key;
                }
            }
        }
    }

    private function hasDestination(string $key, string $slug): bool
    {
        return isset($this->owners[$key]) && ($slug === 'core' || isset($this->authored()[$key][$slug]));
    }

    private function destination(string $key, string $slug): array
    {
        $this->indexLessons();
        [$track, $lesson, $title] = $this->owners[$key];
        $id = self::id($key, $slug);

        return ['id' => $id, 'title' => $this->authored()[$key][$slug][0] ?? $title, 'href' => "/tracks/{$track}/lessons/{$lesson}#{$id}"];
    }

    private static function id(string $key, string $slug): string
    {
        return 'interview-'.Str::slug($key).'-'.$slug;
    }

    private function practiceTitle(array $guided, string $lesson): string
    {
        $example = trim($guided['teaching']['opening']['title'] ?? '');

        return $example !== '' ? $example : $lesson;
    }
}
