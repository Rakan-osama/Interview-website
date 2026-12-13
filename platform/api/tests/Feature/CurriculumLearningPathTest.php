<?php

namespace Tests\Feature;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\FocusedDesign;
use App\Models\LessonQuestion;
use App\Models\PracticeAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class CurriculumLearningPathTest extends TestCase
{
    use RefreshDatabase;

    public function test_grouped_catalog_and_moved_lessons_keep_the_same_identity(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create());
        $tracks = collect($this->getJson('/api/v1/tracks')->assertOk()->json('data'));
        $this->assertSame([
            'php', 'oop', 'solid', 'problem-solving', 'computing', 'sql', 'apis', 'laravel', 'patterns', 'security',
            'system-design', 'delivery', 'feature-design', 'commerce', 'engineering-practice',
        ], $tracks->pluck('section.slug')->unique()->values()->all());
        $this->assertEqualsCanonicalizing(
            collect(app(CurriculumCatalog::class)->lessons())->pluck('legacyKey')->all(),
            $tracks->pluck('lessons')->flatten(1)->pluck('legacyKey')->all(),
        );
        foreach (FocusedDesign::TRACKS as $slug => $keys) {
            $lessons = $tracks->firstWhere('slug', $slug)['lessons'];
            $this->assertSame([...$keys, 'track-exam:'.$slug], array_column($lessons, 'legacyKey'));
            $this->assertSame($slug === 'design-patterns-7' ? 12 : 6, end($lessons)['examQuestionCount']);
        }
        $this->assertSame(['Encapsulation', 'Abstraction', 'Inheritance', 'Polymorphism', 'Object-Oriented Programming Exam'],
            array_column($tracks->firstWhere('slug', 'oop-solid-1')['lessons'], 'title'));
        $patterns = $tracks->where('section.slug', 'patterns')->values();
        $this->assertSame(['Design Patterns'], $patterns->pluck('title')->all());
        $this->assertSame(['Creational', 'Structural', 'Behavioral', 'Data access'], array_values(array_unique(array_filter(
            array_column($patterns->sole()['lessons'], 'group'),
        ))));
        $sql = $tracks->where('section.slug', 'sql')->values();
        $this->assertSame(['SQL Fundamentals', 'Relational Data Modeling', 'Database Performance', 'Database Internals', 'Data Warehousing'], $sql->pluck('title')->all());
        $this->assertSame(['sql-foundation:crud', 'sql-foundation:select'], array_slice(array_column($sql->first()['lessons'], 'legacyKey'), 0, 2));
        $laravel = $tracks->where('section.slug', 'laravel')->values();
        $this->assertCount(26, $laravel);
        foreach ($laravel as $track) {
            $this->assertStringStartsWith('Laravel ', $track['title']);
            $lessons = collect($track['lessons']);
            $this->assertGreaterThanOrEqual(2, $lessons->count());
            $this->assertSame($lessons->last()['id'], $lessons->where('isTrackExam', true)->sole()['id']);
        }
        $this->assertSame('laravel-architecture', $laravel->first()['slug']);
        $this->assertSame('laravel-deployment', $laravel->last()['slug']);
        $this->getJson('/api/v1/tracks/laravel-routing-validation-11')->assertOk()->assertJsonPath('data.slug', 'laravel-routing');

        $lesson = DB::table('lessons')->where('legacy_key', '11-1')->first();
        $oldPath = '/tracks/laravel-routing-validation-11/lessons/'.$lesson->slug;
        $currentPath = '/tracks/laravel-validation/lessons/'.$lesson->slug;
        foreach ([$oldPath, $currentPath] as $url) {
            $this->getJson('/api/v1'.$url)->assertOk()->assertJsonPath('data.id', $lesson->id)
                ->assertJsonPath('data.canonicalPath', $currentPath)->assertJsonPath('data.retiredFrom', null);
        }
        $this->getJson('/api/v1/tracks/laravel-eloquent/lessons/'.$lesson->slug)->assertNotFound();
        $attempt = $this->postJson('/api/v1/lessons/'.$lesson->id.'/practice-attempts')->assertCreated()->json('data.id');
        $this->getJson('/api/v1/lessons/'.$lesson->id.'/questions?attempt='.$attempt)->assertOk()
            ->assertJsonPath('data.attempt.id', $attempt)->assertJsonCount(6, 'data.questions');

        $routing = $laravel->firstWhere('slug', 'laravel-routing');
        $exam = collect($routing['lessons'])->where('isTrackExam', true)->sole();
        $examPath = '/api/v1/tracks/laravel-routing/lessons/'.$exam['slug'];
        $publicLesson = $this->getJson($examPath)->assertOk()->assertJsonMissingPath('data.guidedLesson.questions');
        $publicContent = json_encode($publicLesson->json('data'), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $examQuestions = $this->getJson('/api/v1/lessons/'.$exam['id'].'/questions')->assertOk()
            ->assertJsonCount(6, 'data.questions')->json('data.questions');
        foreach ($examQuestions as $question) {
            $this->assertStringNotContainsString($question['prompt'], $publicContent);
        }

        $this->getJson('/api/v1/tracks/software-engineering-patterns-behavioral')
            ->assertOk()->assertJsonPath('data.slug', 'design-patterns-7');
        $strategy = DB::table('lessons')->where('legacy_key', 'se:patterns-behavioral:strategy')->first();
        $oldStrategy = DB::table('lessons')->where('legacy_key', '7-0')->first();
        $saved = PracticeAttempt::create([
            'user_id' => auth()->id(), 'lesson_id' => $oldStrategy->id, 'score' => 85,
            'status' => 'passed', 'question_set_version' => 6, 'completed_at' => now(),
        ]);
        $savedQuestion = LessonQuestion::create([
            'lesson_id' => $oldStrategy->id, 'version' => 6, 'slug' => 'saved-question',
            'type' => 'short_answer', 'difficulty' => 'applied', 'title' => 'Saved Strategy question',
            'prompt' => 'Which rate policy should execute?', 'answer' => ['direct' => 'The selected rate policy.'],
            'weight' => 100, 'is_required' => true, 'position' => 0,
        ]);
        $saved->responses()->create(['lesson_question_id' => $savedQuestion->id,
            'response' => ['text' => 'Use the selected implementation.'], 'score' => 85, 'submitted_at' => now()]);
        $this->getJson('/api/v1/tracks/design-patterns-7/lessons/strategy-0')
            ->assertOk()->assertJsonPath('data.id', $strategy->id)->assertJsonPath('data.completed', true);
        $this->getJson('/api/v1/tracks/design-patterns-7/lessons/strategy-0?history=1')
            ->assertOk()->assertJsonPath('data.id', $oldStrategy->id)->assertJsonPath('data.archive.hasPractice', true);
        $this->postJson('/api/v1/lessons/'.$oldStrategy->id.'/practice-attempts')->assertGone();
        $this->assertDatabaseHas('practice_attempts', ['id' => $saved->id, 'lesson_id' => $oldStrategy->id, 'score' => 85]);
        $this->getJson('/api/v1/lessons/'.$oldStrategy->id.'/questions?attempt='.$saved->id)->assertOk()
            ->assertJsonPath('data.version', 6)->assertJsonPath('data.questions.0.response.value.text', 'Use the selected implementation.');
        $this->getJson('/api/v1/tracks/software-engineering-patterns-creational/lessons/singleton')
            ->assertOk()->assertJsonPath('data.canonicalPath', '/tracks/design-patterns-7/lessons/singleton');
        $patternsExam = collect($patterns->sole()['lessons'])->last();
        $this->getJson('/api/v1/lessons/'.$patternsExam['id'].'/questions')->assertOk()
            ->assertJsonCount(12, 'data.questions')->assertJsonPath('data.feedbackMode', 'sealed');
        $base = '/api/v1/lessons/'.$patternsExam['id'];
        $this->getJson($base.'/answers')->assertForbidden();
        config(['assessment.openai.key' => null]);
        $examAttempt = $this->postJson($base.'/practice-attempts', ['latest' => true])->assertCreated()
            ->assertJsonPath('data.questionSetVersion', 10)->assertJsonPath('data.total', 12)->json('data.id');
        $attemptPath = '/api/v1/practice-attempts/'.$examAttempt;
        $questions = $this->getJson($attemptPath)->assertOk()->json('data.questions');
        foreach ($questions as $question) {
            $correct = DB::table('question_options')->where('lesson_question_id', $question['id'])
                ->where('is_correct', true)->value('option_key');
            $this->putJson($attemptPath.'/responses/'.$question['id'], [
                'response' => $correct ? ['selected' => [$correct]] : ['text' => 'I would explain the boundary and verify how it behaves on failure.'],
                'submit' => true,
            ])->assertOk()->assertJsonPath('data.feedback', null);
        }
        $this->postJson($attemptPath.'/complete')->assertOk()->assertJsonPath('data.answersUnlocked', true);
        $this->getJson($base.'/answers?version=10')->assertOk()->assertJsonCount(12, 'data.questions');
    }
}
