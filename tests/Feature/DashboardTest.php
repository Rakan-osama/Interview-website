<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CurriculumProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_goal_is_private_and_validated(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->put('/daily-goal', ['daily_goal'=>-1])->assertSessionHasErrors('daily_goal');
        $this->put('/daily-goal', ['daily_goal'=>3, 'user_id'=>$other->id])->assertRedirect('/');
        $this->get('/?days=14')->assertSee('0 / 3 lessons')->assertViewHas('days', fn ($days) => count($days) === 14);
        $this->assertNull($other->fresh()->daily_goal);
        $this->put('/daily-goal', ['daily_goal'=>null])->assertRedirect('/');
        $this->assertNull($owner->fresh()->daily_goal);
    }

    public function test_mastery_requires_completed_track_and_five_distinct_questions(): void
    {
        $owner = User::factory()->create(['timezone'=>'Africa/Cairo']);
        $this->travelTo(now()->setDate(2026,12,20)->setTime(23,30));
        $row = ['title'=>'Routing', 'slug'=>'routing', 'position'=>1];
        $domain = DB::table('domains')->insertGetId($row);
        $track = DB::table('tracks')->insertGetId(['domain_id'=>$domain] + $row);
        $group = DB::table('lesson_groups')->insertGetId(['track_id'=>$track] + $row);
        $lesson = DB::table('lessons')->insertGetId(['lesson_group_id'=>$group,'article'=>'{}','level'=>'Junior'] + $row);
        DB::table('lesson_progress')->insert(['user_id'=>$owner->id,'lesson_id'=>$lesson,'completed_at'=>now()->subHours(4)]);
        $this->actingAs($owner);
        for ($i=1; $i<=5; $i++) {
            $question = DB::table('questions')->insertGetId(['lesson_id'=>$lesson,'type'=>'single_choice','title'=>'Case '.$i,'position'=>$i]);
            $variant = DB::table('question_variants')->insertGetId(['question_id'=>$question,'prompt'=>'Test','answer'=>'Test']);
            DB::table('mcq_attempts')->insert(['user_id'=>$owner->id,'question_variant_id'=>$variant,'answered_at'=>now(),'is_correct'=>$i<=4]);
            if ($i===4) {
                $this->get('/')->assertDontSee('Routing mastery');
            }
        }
        $this->get('/')->assertOk()->assertSee('Routing mastery')->assertViewHas('streak', 2)
            ->assertViewHas('days', fn ($days) => $days['2026-12-21']['quizzes']===5);
        $this->actingAs(User::factory()->create())->get('/')->assertDontSee('Routing mastery');
    }

    public function test_empty_curriculum_has_zero_progress(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->get('/')->assertOk()->assertSee('0 / 0')->assertSee('0% complete');
        $summary = app(CurriculumProgress::class)->for($owner);
        $this->assertSame(0, $summary['overall']['remaining']);
        $this->assertCount(0, $summary['domains']);
        $this->assertFalse($summary['milestones']['Junior']['reached']);
        $this->get('/?recommend=1')->assertSee('No study or review activity is available.');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_milestones_require_complete_coverage_of_earlier_levels(): void
    {
        $owner = User::factory()->create();
        $base = ['title' => 'Topics', 'slug' => 'topics', 'position' => 1];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $ids = [];
        foreach (['Junior', 'Mid-Level', 'Senior'] as $level) {
            $ids[$level] = DB::table('lessons')->insertGetId([
                'slug' => strtolower($level), 'level' => $level, 'lesson_group_id' => $group, 'article' => '{}',
            ] + $base);
        }
        $progress = app(CurriculumProgress::class);
        foreach (['Senior', 'Junior'] as $level) {
            DB::table('lesson_progress')->insert(['user_id' => $owner->id, 'lesson_id' => $ids[$level], 'completed_at' => now()]);
        }
        $summary = $progress->for($owner);
        $this->assertTrue($summary['milestones']['Junior']['reached']);
        $this->assertFalse($summary['milestones']['Mid-Level']['reached']);
        $this->assertFalse($summary['milestones']['Senior']['reached']);
        $this->assertSame(1, $summary['milestones']['Senior']['completed']);
        $this->assertSame(3, $summary['domains']->sole()['tracks']->sole()['total']);

        DB::table('lesson_progress')->insert(['user_id' => $owner->id, 'lesson_id' => $ids['Mid-Level'], 'completed_at' => now()]);
        $summary = $progress->for($owner);
        $this->assertTrue($summary['milestones']['Senior']['reached']);
        $this->assertSame('Completed', $summary['domains']->sole()['tracks']->sole()['status']);
        $this->actingAs($owner)->get('/')->assertSee('Curriculum milestones')->assertSee('100% complete');
    }

    public function test_owner_progress_aggregates_exclude_retired_lessons_and_other_learners(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $base = ['title' => 'Basics', 'slug' => 'basics', 'position' => 1];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $lesson = ['lesson_group_id' => $group, 'article' => '{}', 'level' => 'Junior'] + $base;
        $completed = DB::table('lessons')->insertGetId(['slug' => 'complete'] + $lesson);
        $opened = DB::table('lessons')->insertGetId(['slug' => 'opened'] + $lesson);
        $unseen = DB::table('lessons')->insertGetId(['slug' => 'unseen'] + $lesson);
        $retired = DB::table('lessons')->insertGetId(['slug' => 'retired', 'retired_at' => now()] + $lesson);
        DB::table('lesson_progress')->insert([
            ['user_id' => $owner->id, 'lesson_id' => $completed, 'last_opened_at' => null, 'completed_at' => now()],
            ['user_id' => $owner->id, 'lesson_id' => $opened, 'last_opened_at' => now(), 'completed_at' => null],
            ['user_id' => $owner->id, 'lesson_id' => $retired, 'last_opened_at' => now(), 'completed_at' => now()],
            ['user_id' => $other->id, 'lesson_id' => $unseen, 'last_opened_at' => now(), 'completed_at' => now()],
        ]);

        $progress = app(CurriculumProgress::class)->for($owner);
        $this->assertSame([
            'total' => 3, 'completed' => 1, 'remaining' => 2, 'unstudied' => 1, 'percent' => 33, 'status' => 'In progress',
        ], $progress['overall']);
        $this->assertSame('In progress', $progress['domains']->sole()['tracks']->sole()['status']);
        $this->actingAs($owner)->get('/')->assertOk()->assertSee('1 / 3')->assertSee('33% complete');
        $this->assertDatabaseCount('lesson_progress', 4);
    }

    public function test_continue_and_next_links_follow_manual_completion_and_undo(): void
    {
        $owner = User::factory()->create();
        $base = ['title' => 'Ordered', 'slug' => 'ordered', 'position' => 1];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $article = json_encode(['interview_question' => 'Why?', 'model_answer' => 'Because.'], JSON_THROW_ON_ERROR);
        DB::table('lessons')->insert([
            ['title' => 'First topic', 'slug' => 'first', 'position' => 1, 'lesson_group_id' => $group, 'article' => $article],
            ['title' => 'Next topic', 'slug' => 'next', 'position' => 2, 'lesson_group_id' => $group, 'article' => $article],
        ]);
        $path = '/tracks/ordered/lessons/first';
        $this->actingAs($owner)->get('/')->assertSee('Next incomplete lesson')->assertSee($path)
            ->assertDontSee('Next-session recommendation');
        $this->get('/?recommend=1')->assertSee('Next-session recommendation')->assertSee('This lesson is next in curriculum order.');
        $this->assertDatabaseCount('lesson_progress', 0);
        $this->get($path)->assertOk()->assertSee('Mark as Completed');
        $this->get('/')->assertSee('1 visited, unfinished')->assertSee('1 unvisited')
            ->assertSee('0 assessed by quiz')->assertSee('Recent activity')->assertSee('Resume')->assertSee('First topic')->assertSee('Next topic')->assertSee('0 / 2');
        $this->put($path.'/completion', ['completed' => 1])->assertRedirect($path);
        $this->get('/')->assertDontSee('Resume')->assertSee('Next topic')->assertSee('1 / 2')->assertSee('50% complete');
        $this->put($path.'/completion', ['completed' => 0])->assertRedirect($path);
        $this->get('/')->assertSee('Resume')->assertSee('0 / 2')->assertSee('Skill coverage');
        $this->assertSame(1, app(CurriculumProgress::class)->for($owner)['overall']['unstudied']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_review_distinguishes_visits_bookmarks_and_latest_choice_attempts(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $base = ['title' => 'Review', 'slug' => 'review', 'position' => 1];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $lesson = DB::table('lessons')->insertGetId([
            'title' => 'Bookmarked subject', 'lesson_group_id' => $group,
            'article' => json_encode(['interview_question' => 'Why?', 'model_answer' => 'Because.']),
        ] + $base);
        $variants = [];
        foreach (['Repeated miss' => 'single_choice', 'Corrected choice' => 'multiple_choice', 'Written history' => 'short_answer', 'Withdrawn choice' => 'single_choice'] as $title => $type) {
            $question = DB::table('questions')->insertGetId(['lesson_id' => $lesson, 'type' => $type, 'title' => $title, 'position' => 1]);
            $variants[$title] = DB::table('question_variants')->insertGetId([
                'question_id' => $question, 'prompt' => $title, 'answer' => 'Reference',
                'withdrawal_reason' => $title === 'Withdrawn choice' ? 'Editorial disposition' : null,
            ]);
        }
        foreach ([
            [$owner, 'Repeated miss', false], [$owner, 'Repeated miss', false], [$other, 'Repeated miss', true],
            [$owner, 'Corrected choice', false], [$owner, 'Corrected choice', true],
            [$owner, 'Written history', false], [$owner, 'Withdrawn choice', false],
        ] as [$learner, $title, $correct]) {
            DB::table('mcq_attempts')->insert([
                'user_id' => $learner->id, 'question_variant_id' => $variants[$title],
                'is_correct' => $correct, 'answered_at' => now(),
            ]);
        }
        $path = '/tracks/review/lessons/review';
        $this->actingAs($owner)->put($path.'/bookmark', ['bookmarked' => 1, 'user_id' => $other->id])
            ->assertRedirect($path.'#lesson-actions');
        $this->put($path.'/bookmark', ['bookmarked' => 1])->assertRedirect($path.'#lesson-actions');
        $this->assertDatabaseCount('lesson_review_bookmarks', 1);
        $this->get('/')->assertOk()->assertSee('Unstudied areas')->assertSee('1 lesson still to open or complete')
            ->assertSee('Bookmarked lessons')->assertSee('Bookmarked subject')->assertSee($path.'/practice/'.$variants['Repeated miss'])
            ->assertViewHas('accuracy', 25.0)->assertViewHas('attempts', 4)->assertViewHas('streak', 1)
            ->assertSee('Repeated miss')->assertSee('2 misses')->assertDontSee('Corrected choice')
            ->assertDontSee('Written history')->assertDontSee('Withdrawn choice');
        $this->get('/?recommend=1')->assertSee('Your latest attempt was incorrect.');
        $this->assertDatabaseCount('tasks', 0);
        $this->actingAs($other)->get('/')->assertDontSee('Repeated miss')->assertSee('No review bookmarks here.');
        $this->put($path.'/bookmark', ['bookmarked' => 0])->assertRedirect($path.'#lesson-actions');
        $this->assertDatabaseHas('lesson_review_bookmarks', ['user_id' => $owner->id, 'lesson_id' => $lesson]);
        $this->actingAs($owner)->get($path)->assertSee('Remove review bookmark');
        $this->put($path.'/bookmark', ['bookmarked' => 0])->assertRedirect($path.'#lesson-actions');
        $this->assertDatabaseCount('lesson_review_bookmarks', 0);
    }
}
