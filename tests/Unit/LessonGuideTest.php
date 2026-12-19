<?php

namespace Tests\Unit;

use App\Support\LessonGuide;
use InvalidArgumentException;
use Tests\TestCase;

class LessonGuideTest extends TestCase
{
    public function test_enriched_publication_is_repeatable_and_preserves_practice_source(): void
    {
        $base = ['artifacts' => [['content'=>'original', 'expectedResult'=>'0', 'language'=>'text']]];
        $example = ['label'=>'Case', 'walkthrough'=>['Input','Decision'], 'content'=>'other',
            'run'=>'guided', 'expectedResult'=>'value'];
        $guide = ['source'=>'key','points'=>['why'],'related'=>['next'],'ready'=>['what'],
            'checks'=>[['task'=>'first'],['task'=>'second']],
            'examples'=>array_map(fn ($id) => ['id'=>$id] + $example, ['first','second','third'])];
        $result = LessonGuide::merge($base, $guide, 'key');
        $this->assertCount(3, $result['artifacts']);
        $this->assertSame('original', $result['artifacts'][0]['content']);
        $this->assertSame('0', $result['artifacts'][0]['expectedResult']);
        $this->assertSame($result, LessonGuide::merge($result, $guide, 'key'));
        $this->assertSame($base, LessonGuide::publish('unknown', 'key', $base));
        $this->expectException(InvalidArgumentException::class);
        LessonGuide::merge($base, $guide, 'other');
    }
}
