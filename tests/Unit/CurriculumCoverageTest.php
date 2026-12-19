<?php

namespace Tests\Unit;

use App\Support\LessonGuide;
use Tests\TestCase;

class CurriculumCoverageTest extends TestCase
{
    public function test_all_reviewed_lessons_have_reachable_examples_and_independent_checks(): void
    {
        $load = fn ($name) => json_decode(file_get_contents(database_path("content/$name.json")), true, flags: JSON_THROW_ON_ERROR);
        $lessons = collect($load('reviewed-batches'))->flatMap($load)->keyBy('slug');
        $this->assertCount(531, $lessons);
        $this->assertCount(count($lessons), glob(database_path('content/guides/*.json')));
        $seen = [];
        foreach ($lessons as $slug => $lesson) {
            $content = LessonGuide::publish($slug, $lesson['source_key'], ['artifacts'=>[[
                'content'=>$lesson['code'], 'language'=>$lesson['language'] ?? 'php', 'expectedResult'=>$lesson['expected'],
            ]]]);
            $guide = $content['guide'];
            $this->assertGreaterThanOrEqual(3, count(array_unique($guide['ready'])), $slug);
            $this->assertNotEmpty($guide['advanced'], $slug);
            $this->assertNotEmpty($guide['points'], $slug);
            foreach ($guide['related'] as [$next]) {
                $this->assertTrue($next !== $slug && $lessons->has($next), $slug);
            }
            $this->assertSame('main', $content['artifacts'][0]['id']);
            foreach ($content['artifacts'] as $example) {
                $input = isset($example['contextFrom']) ? $content['artifacts'][1]['content'] : $example['content'];
                $key = hash('sha256', $input.$example['label'].$example['purpose'].$example['expectedResult']);
                $this->assertArrayNotHasKey($key, $seen, $slug);
                $seen[$key] = $slug;
                $this->assertGreaterThanOrEqual(2, count(array_unique(array_filter($example['walkthrough']))), $slug);
                if ($example['run'] === 'php') {
                    $this->assertStringStartsWith('<?php', $example['content']);
                }
            }
            foreach ($guide['checks'] as $check) {
                foreach (['task','hint','answer'] as $field) {
                    $this->assertNotEmpty($check[$field], $slug);
                }
                if (isset($check['options'])) {
                    $this->assertCount(1, array_filter(array_column($check['options'], 1)), $slug);
                }
                if (isset($check['code'])) {
                    $this->assertNotSame($check['code'], $check['solution'], $slug);
                    $this->assertTrue(filled($check['expected']), $slug);
                }
            }
        }
    }
}
