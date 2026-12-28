<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LearningTest extends TestCase
{
    use RefreshDatabase;

    public function test_inline_learning_keeps_the_practice_and_completion_controls_independent(): void
    {
        $guide = json_decode(file_get_contents(database_path('content/guides/complexity-analysis-0.json')), true);
        $base = ['title'=>'Complexity analysis', 'position'=>1, 'slug'=>'complexity-analysis-0'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id'=>$domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id'=>$track] + $base);
        DB::table('lessons')->insert($base + [
            'lesson_group_id'=>$group, 'source_key'=>$guide['source'],
            'article'=>json_encode([
                'interview_question'=>'What grows?', 'model_answer'=>'The number of comparisons.',
                'learning_content'=>json_encode(['definition'=>'Count comparisons.', 'artifacts'=>[[
                    'content'=>'<?php echo 10;', 'expectedResult'=>'10', 'language'=>'php',
                ]]]),
            ]),
        ]);
        $path = '/tracks/complexity-analysis-0/lessons/complexity-analysis-0';
        $this->actingAs(User::factory()->create())->get($path)->assertOk()
            ->assertSeeInOrder(['What you’ll learn','Core ideas','Example 1 of 6','Example 6 of 6',
                'Try it yourself','Explained solution','Ready for practice?','Browse practice questions'])
            ->assertSee('data-runner="php"',false)->assertSee('href="#case-scan"',false);
        $this->put($path.'/completion', ['completed'=>1])->assertRedirect($path);
        $this->assertNotNull(DB::table('lesson_progress')->value('completed_at'));
    }

    public function test_catalog_filters_group_all_tracks_and_keep_full_progress_for_mixed_levels(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $domain = DB::table('domains')->insertGetId(['title'=>'Core', 'slug'=>'core', 'position'=>1]);
        $data = DB::table('domains')->insertGetId(['title'=>'Data', 'slug'=>'data', 'position'=>2]);
        foreach (range(1, 14) as $index) {
            $slug = sprintf('track-%02d', $index);
            $base = ['title'=>$slug, 'slug'=>$slug, 'position'=>15-$index];
            $track = DB::table('tracks')->insertGetId($base + ['domain_id'=>$index === 14 ? $data : $domain]);
            $group = DB::table('lesson_groups')->insertGetId($base + ['track_id'=>$track]);
            foreach (['Junior', 'Senior'] as $level) {
                $id = DB::table('lessons')->insertGetId([
                    'slug'=>$slug.'-'.strtolower($level), 'level'=>$level, 'lesson_group_id'=>$group,
                    'article'=>'{}',
                ] + $base);
                if ($index === 3 || ($index === 2 && $level === 'Junior')) {
                    DB::table('lesson_progress')->insert(['lesson_id'=>$id,'user_id'=>$user->id,'completed_at'=>now()]);
                }
            }
        }
        $this->get('/tracks')->assertOk()
            ->assertSee('href="#category-data"', false)
            ->assertSeeInOrder(['id="category-core"', 'data-track="track-13"', 'data-track="track-01"',
                'id="category-data"', 'data-track="track-14"'], false)
            ->assertDontSee('pagination');
        $path = '/tracks?domain=core&level=Junior&sort=title';
        $this->get($path)->assertOk()->assertSeeInOrder(['track-01','track-02','track-03'])
            ->assertSee('category-core')->assertDontSee('category-data')->assertDontSee('page=2')->assertSee('track-13')
            ->assertSee('Junior · Senior')->assertSee('1 / 2 lessons')->assertDontSee('catalog-domain');
        $this->get($path.'&page=2')->assertSee('track-13')->assertSee('track-01');
        $this->get('/tracks?completion=finished')->assertSee('Review')->assertSee('track-03')->assertDontSee('track-02');
        $this->get('/tracks?completion=started')->assertSee('Continue Learning')->assertSee('track-02-senior');
        $this->get('/tracks?sort=progress')->assertSeeInOrder(['track-03','track-02']);
    }

    public function test_catalog_searches_metadata_and_modules_and_resumes_only_the_current_learner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $base = ['position'=>1, 'title'=>'Foundations', 'slug'=>'foundations'];
        $domain = DB::table('domains')->insertGetId($base);
        foreach (range(1, 4) as $index) {
            $track = DB::table('tracks')->insertGetId([
                'domain_id'=>$domain, 'title'=>"Track $index", 'slug'=>"course-$index",
                'position'=>$index, 'description'=>"Topic $index",
            ]);
            $group = DB::table('lesson_groups')->insertGetId([
                'track_id'=>$track, 'title'=>"Module $index", 'slug'=>"module-$index",
            ] + $base);
            $id = DB::table('lessons')->insertGetId([
                'lesson_group_id'=>$group, 'title'=>"Lesson $index", 'slug'=>"unit-$index",
                'level'=>'Junior', 'article'=>'{}',
            ] + $base);
            DB::table('lesson_progress')->insert([
                'user_id'=>$user->id, 'lesson_id'=>$id, 'last_opened_at'=>now()->subDays(5-$index),
            ]);
        }
        $this->get('/tracks')->assertViewHas('continuing', fn ($rows) =>
            $rows->pluck('track.track')->all() === ['course-4','course-3','course-2']);
        $this->get('/tracks?sort=recent')->assertSeeInOrder(['data-track="course-4"','data-track="course-1"'], false);
        $this->get('/tracks?q=foundations')->assertSee('4 tracks');
        $this->get('/tracks?q=Topic+2')->assertSee('course-2')->assertDontSee('course-1');
        $this->get('/tracks?q=Module+3')->assertSee('/tracks/course-3/lessons/unit-3')->assertDontSee('course-1');
        $this->actingAs(User::factory()->create())->get('/tracks')->assertDontSee('aria-label="Continue learning"', false);
    }

    public function test_worked_code_and_expected_output_are_escaped(): void
    {
        $user = User::factory()->create();
        $base = ['title' => 'Output', 'position' => 1, 'slug' => 'output'];
        $domain = DB::table('domains')->insertGetId($base);
        $track = DB::table('tracks')->insertGetId(['domain_id' => $domain] + $base);
        $group = DB::table('lesson_groups')->insertGetId(['track_id' => $track] + $base);
        $code = '<?php echo "</textarea><script>example</script>";';
        $output = '</textarea><script>example</script>';
        DB::table('lessons')->insert([
            'lesson_group_id' => $group,
            'article' => json_encode([
                'interview_question' => 'What is printed?',
                'model_answer' => 'The string.',
                'learning_content' => json_encode(['artifacts' => [[
                    'language' => 'text',
                    'label' => 'Worked example',
                    'purpose' => 'Compare code and output',
                    'content' => $code,
                    'expectedResult' => $output,
                ]]], JSON_THROW_ON_ERROR),
            ], JSON_THROW_ON_ERROR),
        ] + $base);

        $this->actingAs($user)->get('/tracks/output/lessons/output')->assertOk()
            ->assertSee('data-code="application/x-httpd-php"', false)
            ->assertSee($code)->assertSee($output)->assertDontSee($output, false)
            ->assertSee('Expected result')->assertSee('Run PHP locally');
    }

    public function test_free_navigation_manual_completion_and_ownership(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $base = ['title' => 'Logic', 'position' => 1, 'slug' => 'logic'];
        DB::table('domains')->insert($base);
        DB::table('tracks')->insert($base + ['domain_id' => 1]);
        DB::table('tracks')->insert(['domain_id' => 1, 'slug' => 'other'] + $base);
        DB::table('lesson_groups')->insert(['track_id' => 1] + $base);
        foreach (['first', 'last', 'retired'] as $slug) {
            DB::table('lessons')->insert([
                'slug' => $slug, 'lesson_group_id' => 1, 'retired_at' => $slug === 'retired' ? now() : null,
                'article' => json_encode(['interview_question' => 'Why?', 'model_answer' => 'Because.']),
            ] + $base);
        }
        $path = '/tracks/logic/lessons/last';
        $this->get($path)->assertRedirect('/login');
        $this->actingAs($a);
        $this->get('/tracks/logic')->assertOk()->assertSee('Not started');
        $this->get('/tracks/logic/groups/logic/review')->assertOk()->assertSee('Why?')->assertDontSee('Because.');
        $this->get('/tracks/other/lessons/last')->assertNotFound();
        $this->get('/tracks/logic/lessons/retired')->assertNotFound();
        $this->get($path)->assertOk()->assertSee('Previous lesson')->assertDontSee('Next lesson')->assertSee('Mark as Completed');
        $this->assertDatabaseHas('lesson_progress', ['user_id' => $a->id, 'lesson_id' => 2, 'completed_at' => null]);
        $this->get('/tracks')->assertSee('Continue')->assertSee($path);
        $this->get('/tracks?status=visited')->assertSee($path)->assertDontSee('/tracks/logic/lessons/first');
        $this->get('/tracks?status=unvisited')->assertDontSee($path)->assertSee('/tracks/logic/lessons/first');
        $this->get('/tracks?q=missing&status=visited')->assertSee('No matching tracks or lessons');
        $this->get('/tracks?status=visited&level=Senior')->assertDontSee($path);
        $this->actingAs($b)->get('/tracks?status=visited')->assertDontSee($path);
        $this->actingAs($a);
        $this->put($path.'/completion', ['completed' => 1])->assertRedirect($path);
        $date = DB::table('lesson_progress')->value('completed_at');
        $this->assertNotNull($date);
        $this->travel(5)->seconds();
        $this->put($path.'/completion', ['completed' => 1])->assertRedirect($path);
        $this->get($path)->assertSee('Undo completion');
        $this->assertDatabaseCount('lesson_progress', 1);
        $this->assertSame($date, DB::table('lesson_progress')->value('completed_at'));
        $this->get('/tracks')->assertSee('1 / 2 lessons');
        $this->put($path.'/completion', ['completed'=>1,'advance'=>1])->assertRedirect('/tracks/logic');
        $this->put('/tracks/logic/lessons/first/completion', ['completed'=>1,'advance'=>1])->assertRedirect($path);
        $this->get($path)->assertSee('data-lesson-done="first"', false)
            ->assertSee('data-lesson-done="last"', false)->assertSeeText('Done');
        $this->put('/tracks/logic/lessons/first/completion', ['completed'=>0])->assertRedirect();
        $this->get($path)->assertDontSee('data-lesson-done="first"', false)
            ->assertSee('data-lesson-done="last"', false);
        $this->post($path.'/notes', ['body' => '<script>private</script>'])->assertRedirect();
        $notePath = '/notes/'.DB::table('notes')->where('user_id', $a->id)->value('id');
        $this->get($path)->assertSee($notePath)->assertDontSee('<script>private</script>');
        $this->get($notePath)->assertSee('<script>private</script>')->assertDontSee('<script>private</script>', false);
        $this->actingAs($b)->get($path)->assertDontSee('private')->assertSee('Mark as Completed')
            ->assertDontSee('data-lesson-done', false);
        $this->put($path.'/completion', ['completed' => 0, 'user_id' => $a->id])->assertRedirect();
        $this->actingAs($a)->get($path)->assertSee('Undo completion');
        $this->put($path.'/completion', ['completed' => 0])->assertRedirect();
        $this->get($path)->assertSee('Mark as Completed');
        $this->get('/tracks')->assertSee('0 / 2 lessons');
    }
}
