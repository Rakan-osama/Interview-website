<?php

namespace Tests\Unit;

use App\Support\CodeLanguage;
use App\Support\PracticeIdeas;
use Tests\TestCase;

class PracticeCatalogTest extends TestCase
{
    public function test_a_reviewed_lesson_rejects_an_unclassified_addition(): void
    {
        $catalog = app(PracticeIdeas::class);
        $lesson = array_key_first($catalog->lessons);
        $inventory = [];
        foreach ($catalog->lessons[$lesson]['open'] as $key) {
            $inventory[$key] = $key;
        }
        $catalog->validateLesson($lesson, $inventory);
        $this->expectExceptionMessage('Practice catalog mismatch');
        $catalog->validateLesson($lesson, $inventory + ['v:new'=>'Another variant']);
    }

    public function test_similar_prompts_are_flagged_across_formats(): void
    {
        $catalog = app(PracticeIdeas::class);
        $lesson = '01M7K34QAGWZ6FP03YCR4GCTZ9';
        $inventory = [];
        foreach ($catalog->lessons[$lesson]['open'] as $key) {
            $inventory[$key] = 'Reserve a seat and reject an oversized order.';
        }
        $warnings = $catalog->validateLesson($lesson, $inventory);
        $this->assertNotEmpty($warnings);
        $this->assertSame([], $catalog->archivedVariants(\App\Models\Lesson::make()->forceFill(['source_key'=>$lesson])));
    }

    public function test_reviewed_prompts_have_unique_keys_and_consistent_response_formats(): void
    {
        $reviewed = [];
        foreach (app(PracticeIdeas::class)->lessons as $entry) {
            foreach ($entry['open'] as $key) {
                $reviewed[$key] = true;
            }
        }
        $seen = [];
        $counts = ['written'=>0, 'code'=>0, 'mixed'=>0];
        foreach (glob(database_path('content/practice/*.json')) as $file) {
            $entries = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
            foreach ($entries as $key => $entry) {
                $this->assertMatchesRegularExpression('/^[lv]:.+$/', $key);
                $this->assertArrayHasKey($key, $reviewed, "Classify $key under a lesson objective");
                $this->assertArrayNotHasKey($key, $seen, $key);
                $seen[$key] = true;
                $this->assertNotSame('', trim($entry['prompt']), $key);
                $this->assertArrayHasKey($entry['mode'], $counts, $key);
                $counts[$entry['mode']]++;
                if ($entry['mode'] === 'written') {
                    $this->assertArrayNotHasKey('starter', $entry, $key);
                    continue;
                }
                $this->assertNotNull(CodeLanguage::mode($entry['language'], ''), $key);
                if (isset($entry['reference']['code'])) {
                    $code = trim($entry['reference']['code']);
                    $this->assertNotEmpty($code, $key);
                    $this->assertNotSame($code, trim($entry['starter'] ?? ''), $key);
                    if ($entry['language'] === 'php') {
                        token_get_all($code, TOKEN_PARSE);
                    }
                }
            }
        }
        $this->assertEqualsCanonicalizing(array_keys($seen), array_keys($reviewed));
        $this->assertGreaterThanOrEqual(2871, count($seen));
        $this->assertGreaterThan(0, $counts['mixed']);
    }
}
