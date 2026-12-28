<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class QuestionPracticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_sheet_feedback_and_visible_questions_are_batched_and_scoped(): void
    {
        $this->actingAs($user = User::factory()->create());
        $lesson = $this->lesson('auto', 'batch');
        $path = '/tracks/auto/lessons/batch/practice';
        $ids = [];
        foreach ([1, 12] as $size) {
            while (count($ids) < $size) {
                $ids[] = $id = $this->variant($lesson, 'short_answer', 'Explain '.count($ids));
                DB::table('question_variant_drafts')->insert([
                    'user_id' => $user->id, 'question_variant_id' => $id, 'body' => 'Answer', 'submitted_answer' => 'Answer',
                ]);
            }
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get("$path/sheet")->assertOk()->assertSee('Show Professional Answer');
            $counts[] = count(DB::getQueryLog());
            DB::disableQueryLog();
        }
        $this->assertSame($counts[0], $counts[1]);
        $other = $this->variant($this->lesson('auto', 'other'), 'short_answer', 'Other');
        $this->postJson("$path/views", ['ids' => [$other, $ids[0]]])->assertNotFound();
        $this->postJson("$path/views", ['ids' => [$ids[0], $ids[0]]])->assertUnprocessable();
        $this->assertDatabaseCount('question_variant_views', 0);
        $this->postJson("$path/views", compact('ids'))->assertNoContent();
        $this->postJson("$path/views", compact('ids'))->assertNoContent();
        $this->assertDatabaseCount('question_variant_views', 12);
    }

    public function test_final_submission_completes_only_the_owners_lesson_in_any_order(): void
    {
        $lesson = $this->lesson('auto', 'example');
        $path = '/tracks/auto/lessons/example';
        $mcq = $this->variant($lesson, 'single_choice', 'Choose');
        $this->option($mcq, true, 'Yes');
        $wrong = $this->option($mcq, false, 'No');
        $written = $this->variant($lesson, 'short_answer', 'Explain');
        $retired = $this->variant($lesson, 'short_answer', 'Removed');
        DB::table('question_variants')->where('id', $retired)->update(['withdrawal_reason'=>'Removed']);

        foreach ([0, 1, 2] as $last) {
            $this->actingAs($owner = User::factory()->create());
            $key = ['user_id'=>$owner->id, 'lesson_id'=>$lesson];
            $this->get($path)->assertOk();
            $this->postJson("$path/practice/respond/$written", ['action'=>'draft', 'written_draft'=>'Draft'])
                ->assertJsonPath('lessonCompleted', false);
            $requests = [
                ["$path/practice/$mcq/attempts", ['submission_id'=>(string) Str::uuid(), 'options'=>[$wrong]]],
                ["$path/practice/respond/$written", ['action'=>'submit', 'written_draft'=>'Explanation']],
                ["$path/practice/respond", ['action'=>'submit', 'written_draft'=>'Lesson response']],
            ];
            $final = $requests[$last];
            unset($requests[$last]);
            foreach ($requests as $request) {
                $this->postJson(...$request)->assertOk()->assertJsonPath('lessonCompleted', false);
                $this->assertDatabaseHas('lesson_progress', $key + ['completed_at'=>null]);
            }
            $this->postJson(...$final)->assertOk()->assertJsonPath('lessonCompleted', true);
            $time = DB::table('lesson_progress')->where($key)->value('completed_at');
            $this->assertNotNull($time);
            $this->get($path)->assertSee('data-lesson-done="example"', false)->assertSee('Undo completion');
            $this->travel(5)->seconds();
            $this->postJson(...$final)->assertOk();
            $this->assertDatabaseHas('lesson_progress', $key + ['completed_at'=>$time]);
            $this->put("$path/completion", ['completed'=>0])->assertRedirect();
            $this->get("$path/practice/sheet")->assertOk();
            $this->assertDatabaseHas('lesson_progress', $key + ['completed_at'=>null]);
        }
    }

    public function test_mcqs_and_distinct_skills_are_available_together(): void
    {
        $this->actingAs($owner = User::factory()->create());
        $lesson = $this->lesson('oop-solid-1', 'encapsulation');
        DB::table('lessons')->where('id', $lesson)->update(['source_key'=>'01M7K34QAGWZ6FP03YCR4GCTZ9']);
        $path = '/tracks/oop-solid-1/lessons/encapsulation/practice';
        $ids = [];
        foreach (['01M8VXBE7FT5HCCJJS4CDAC7NG', '01M99N0ZRA6QKD5WX9RCWC9XWW',
            '01M9QR24E8HW8KGC9YYSXR9AXE', 'curated:guard-order-state-transitions',
            '01M93Z7DZQ71WX9DAFZ781H0KY'] as $key) {
            $id = $this->variant($lesson, 'short_answer', $key);
            DB::table('question_variants')->where('id', $id)->update(['source_key'=>$key, 'prompt'=>$key]);
            $ids[] = $id;
        }
        $mcq = $this->variant($lesson, 'single_choice', 'Old MCQ');
        DB::table('question_variants')->where('id', $mcq)->update(['source_key'=>'curated:reject-reservation-atomically']);
        $sheet = $this->get("$path/sheet")->assertOk()->assertDontSee('Show Professional Answer');
        $this->assertSame(7, substr_count($sheet->getContent(), 'data-state="Unanswered"'));
        $this->assertSame(5, substr_count($sheet->getContent(), 'data-runner="php"'));
        $this->assertSame(5, substr_count($sheet->getContent(), 'name="explanation"'));
        $this->get("$path/$mcq")->assertOk()->assertSee('Check answer');
        $this->postJson("$path/respond/$ids[1]", ['action'=>'submit','written_draft'=>'<?php echo 1;'])
            ->assertUnprocessable();
        $this->postJson("$path/respond/$ids[1]", ['action'=>'submit','written_draft'=>'<?php echo 1;', 'explanation'=>'Immutable dates'])
            ->assertOk()->assertSee('Wrong renewal base');
        $this->actingAs(User::factory()->create())->get("$path/sheet")->assertOk()
            ->assertDontSee('Previous work on merged questions')->assertDontSee('Wrong renewal base');
    }

    public function test_only_a_reviewed_duplicate_moves_to_private_history(): void
    {
        $this->actingAs($owner = User::factory()->create());
        $lesson = $this->lesson('php-fundamentals-0', 'labels');
        DB::table('lessons')->where('id', $lesson)->update(['source_key'=>'01M7K34Q88ZTK31XHC3CN513TV']);
        $path = '/tracks/php-fundamentals-0/lessons/labels/practice';
        $old = $this->variant($lesson, 'short_answer', 'Old label exercise');
        DB::table('question_variants')->where('id', $old)->update(['source_key'=>'01M936HYB5JEFHZRZC1QXMAYYS']);
        DB::table('question_variant_drafts')->insert([
            'user_id'=>$owner->id, 'question_variant_id'=>$old, 'body'=>'My old draft',
            'submitted_answer'=>'My previous solution', 'submitted_at'=>now(),
        ]);
        $sheet = $this->get("$path/sheet")->assertOk()->assertSee('Previous work on merged questions')
            ->assertDontSee('My previous solution')->assertDontSee('Show Professional Answer');
        $this->get("$path/$old")->assertOk()->assertSee('My old draft')->assertSee('My previous solution')
            ->assertDontSee('Submit Answer');
        $this->postJson("$path/respond/$old", ['action'=>'submit','written_draft'=>'New'])->assertGone();
        $this->actingAs(User::factory()->create())->get("$path/sheet")->assertDontSee('Previous work on merged questions');
        $this->get("$path/$old")->assertOk()->assertDontSee('My previous solution')->assertDontSee('My old draft');
    }

    public function test_seat_reservation_uses_an_editor_and_preserves_previous_submissions(): void
    {
        $this->actingAs($owner = User::factory()->create());
        $lesson = $this->lesson('oop-solid-1', 'encapsulation');
        $id = $this->variant($lesson, 'short_answer', 'Reserve seats');
        DB::table('question_variants')->where('id', $id)->update([
            'source_key'=>'01M8VXBE7FT5HCCJJS4CDAC7NG',
            'answer'=>'Private reservation solution',
        ]);
        $path = '/tracks/oop-solid-1/lessons/encapsulation/practice';
        foreach (['sheet', $id] as $page) {
            $this->get("$path/$page")->assertOk()->assertSee('data-kind="Coding"', false)
                ->assertSee('data-runner="php"', false)->assertSee('public function reserve')
                ->assertSee('Your explanation')->assertDontSee('Private reservation solution');
        }
        DB::table('question_variant_drafts')->insert([
            'user_id'=>$owner->id, 'question_variant_id'=>$id, 'body'=>'public int $remaining = 3;',
            'submitted_answer'=>'Earlier work', 'submitted_at'=>now(),
        ]);
        $this->get("$path/sheet")->assertOk()->assertSee('public int $remaining = 3;')
            ->assertSee('<details class="sheet-feedback">', false)->assertSee('Earlier work')
            ->assertSee('Private reservation solution')->assertSee('private int $remaining = 3;');
    }

    public function test_sql_and_configuration_editors_keep_case_material_separate_from_code(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([
            ['sql-fundamentals', '01M8W5B11YHH568FBDBEYTG492', 'sql', 'LEFT JOIN invoices', false],
            ['delivery-engineering-git-docker-ci-cd', '01M8QAZ8PHZ60H309DAFG17YER', 'yaml', 'service_healthy', true],
        ] as [$track, $key, $language, $solution, $mixed]) {
            $lesson = $this->lesson($track, 'example-'.$language);
            $id = $this->variant($lesson, 'short_answer', 'Exercise');
            DB::table('question_variants')->where('id', $id)->update([
                'source_key'=>$key,
                'details'=>json_encode(['artifact'=>['kind'=>'case evidence','content'=>'Original evidence.']]),
            ]);
            $path = "/tracks/$track/lessons/example-$language/practice";
            foreach (['sheet', $id] as $page) {
                $html = $this->get("$path/$page")->assertOk()
                    ->assertSee('data-editor data-language="'.$language.'"', false)
                    ->assertDontSee('Run Code')->assertDontSee($solution)->getContent();
                $this->assertSame($mixed, str_contains($html, 'name="explanation"'));
                $this->assertStringNotContainsString('Original evidence.', explode('</textarea>', explode('data-editor data-language=', $html)[1])[0]);
            }
            $this->postJson("$path/respond/$id", [
                'action'=>'submit', 'written_draft'=>$mixed ? '# TODO' : '-- TODO', 'explanation'=>'Reason',
            ])->assertUnprocessable();
            $this->postJson("$path/respond/$id", [
                'action'=>'submit', 'written_draft'=>$mixed ? 'services: {}' : 'SELECT 1', 'explanation'=>'Reason',
            ])->assertOk()->assertSee($solution);
        }
    }

    public function test_lesson_interview_can_request_code_with_a_separate_explanation(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('demo', 'coding');
        DB::table('lessons')->where('id', $lesson)->update(['article'=>json_encode([
            'interview_question'=>'Implement an identity function in PHP and explain its return value.',
            'model_answer'=>'Return the input directly.',
        ])]);
        $path = '/tracks/demo/lessons/coding/practice';
        $this->get("$path/sheet")->assertOk()->assertSee('Your explanation')
            ->assertSee('data-kind="Coding"', false)->assertDontSee('Return the input directly.');
        $this->postJson("$path/respond", ['action'=>'submit', 'written_draft'=>'<?php echo 42;'])->assertUnprocessable();
        $this->postJson("$path/respond", [
            'action'=>'submit', 'written_draft'=>'<?php function identity($x) { return $x; }', 'explanation'=>'Identity',
        ])->assertOk()->assertSee('Return the input directly.');
        $this->assertDatabaseHas('draft_answers', ['lesson_id'=>$lesson,'submitted_explanation'=>'Identity']);
    }

    public function test_mixed_code_and_reasoning_are_saved_together_and_revealed_only_to_the_submitter(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner);
        $lesson = $this->lesson('php-fundamentals-0', 'comparison-pitfalls-1');
        $id = $this->variant($lesson, 'short_answer', 'Repair the validator');
        $path = '/tracks/php-fundamentals-0/lessons/comparison-pitfalls-1/practice';
        $starter = "<?php\nfunction acceptsCode(array \$row): bool { return false; }";
        DB::table('question_variants')->where('id', $id)->update([
            'source_key' => '01M8VVN50RQ2GE1DNEXY4ZX66S',
            'details' => json_encode(['artifact'=>['kind'=>'code','language'=>'php','content'=>$starter]]),
        ]);
        $this->get("$path/$id")->assertOk()->assertSee('Repair acceptsCode')
            ->assertSee('Your explanation')->assertSee('data-runner="php"', false)
            ->assertDontSee('Show Professional Answer')->assertDontSee('is_string');
        $url = "$path/respond/$id";
        $code = "<?php\n// My implementation\nreturn true;";
        $this->postJson($url, ['action'=>'draft','explanation'=>'Initial analysis'])->assertOk()->assertJsonPath('feedback', null);
        $this->get("$path/sheet")->assertSee('Initial analysis')->assertDontSee('is_string');
        $this->postJson($url, ['action'=>'submit','written_draft'=>$code])->assertUnprocessable();
        $this->postJson($url, ['action'=>'submit','written_draft'=>$starter,'explanation'=>'Reason'])->assertUnprocessable();
        $this->postJson($url, ['action'=>'submit','written_draft'=>$code,'explanation'=>'My reasoning'])->assertOk()
            ->assertSee('Show Professional Answer')->assertSee('is_string')->assertSee('My reasoning');
        $this->postJson($url, ['action'=>'draft','written_draft'=>$code,'explanation'=>'Next draft'])->assertOk();
        $this->assertDatabaseHas('question_variant_drafts', [
            'question_variant_id'=>$id, 'user_id'=>$owner->id, 'submitted_answer'=>$code,
            'explanation'=>'Next draft', 'submitted_explanation'=>'My reasoning',
        ]);
        foreach (["$path/sheet", "$path/$id"] as $page) {
            $this->get($page)->assertOk()->assertSee('<details class="sheet-feedback">', false)
                ->assertSee('My reasoning')->assertSee('Next draft')->assertSee('is_string');
        }
        $this->actingAs(User::factory()->create())->get("$path/$id")
            ->assertDontSee('Next draft')->assertDontSee('My reasoning')->assertDontSee('is_string');
    }

    public function test_php_checks_use_highlighted_code_on_both_practice_views(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('php', 'strict');
        $id = $this->variant($lesson, 'artifact_analysis', 'Repair');
        $checks = 'function checkCase(bool $passes): void { echo $passes ? "PASS" : "<FAIL>"; }';
        DB::table('question_variants')->where('id', $id)->update([
            'details' => json_encode(['artifact'=>[
                'kind'=>'php-practice', 'language'=>'php', 'content'=>'<?php echo 1;',
                'checks'=>$checks, 'expected'=>'One result',
            ]]),
        ]);
        foreach (['sheet', $id] as $page) {
            $this->get('/tracks/php/lessons/strict/practice/'.$page)->assertOk()
                ->assertSee('Checks.php')
                ->assertSee('data-runner="php"',false)->assertSee('Run Code')
                ->assertSee('Submit Answer')->assertDontSee('Reference answer')
                ->assertSee('<code data-code="text/x-php">'.e($checks).'</code>', false)
                ->assertDontSee('<FAIL>', false)
                ->assertSee('<p class="preserve">One result</p>', false);
        }
    }

    public function test_inline_sheet_protects_solutions_and_restores_only_the_owners_work(): void
    {
        $owner = User::factory()->create();
        $lesson = $this->lesson('inline','case');
        $path = '/tracks/inline/lessons/case/practice';
        $writing = $this->variant($lesson,'short_answer','Explain');
        $coding = $this->variant($lesson,'artifact_analysis','Repair');
        $starter = '<?php echo 1;';
        DB::table('question_variants')->where('id',$coding)->update(['details'=>json_encode([
            'artifact'=>['language'=>'php','kind'=>'php-practice','content'=>$starter],
        ])]);
        $mcq = $this->variant($lesson,'single_choice','Select');
        $right = $this->option($mcq,true,'Choice A');
        $this->option($mcq,false,'Choice B');
        foreach (range(1,12) as $i) {
            $last = $this->variant($lesson,'short_answer','Prompt '.$i);
        }
        $this->actingAs($owner)->get($path.'/sheet')->assertOk()->assertSee('Question 16')
            ->assertSee('question-'.$last)->assertDontSee('Reference answer')->assertDontSee('Lesson answer')
            ->assertDontSee('Reason for Choice A')->assertSee('data-runner="php"',false);
        $this->assertDatabaseCount('question_variant_views',0);
        $this->postJson($path.'/respond/'.$coding,['action'=>'submit','written_draft'=>$starter])->assertUnprocessable();
        $this->postJson($path.'/respond/'.$coding,['action'=>'submit','written_draft'=>'<?php // todo'])->assertUnprocessable();
        $this->postJson($path.'/respond/'.$writing,['action'=>'submit','written_draft'=>' '])->assertUnprocessable();
        $this->postJson($path.'/respond/'.$writing,['action'=>'draft','written_draft'=>'private draft'])
            ->assertOk()->assertJsonPath('feedback',null);
        $this->get($path.'/sheet')->assertSee('private draft')->assertDontSee('Reference answer');
        $this->postJson($path.'/respond/'.$writing,['action'=>'submit','written_draft'=>'My reasoning'])
            ->assertOk()->assertSee('Reference answer')->assertDontSee('<script>',false);
        $this->postJson($path.'/respond',['action'=>'submit','written_draft'=>'General reasoning'])
            ->assertOk()->assertSee('Lesson answer');
        $data = ['options'=>[$right],'submission_id'=>(string) Str::uuid()];
        foreach ([1,2] as $i) {
            $this->postJson($path.'/'.$mcq.'/attempts',$data)->assertOk()->assertJsonPath('correct',true);
        }
        $this->assertDatabaseCount('mcq_attempts',1);
        $this->get($path.'/sheet')->assertSee('My reasoning')->assertSee('General reasoning')->assertSee('Reason for Choice A');
        $this->actingAs(User::factory()->create())->get($path.'/sheet')->assertDontSee('My reasoning')
            ->assertDontSee('General reasoning')->assertDontSee('Reason for Choice A');
    }

    public function test_explicit_legacy_language_maps_untagged_code_without_reclassifying_prose(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('problem-solving-with-php-25', 'pair');
        $variant = $this->variant($lesson, 'artifact_analysis', 'Pair');
        $path = '/tracks/problem-solving-with-php-25/lessons/pair/practice/'.$variant;
        foreach (['code', 'case evidence'] as $kind) {
            DB::table('question_variants')->where('id',$variant)->update([
                'details'=>json_encode(['artifact'=>['kind'=>$kind, 'language'=>'text', 'content'=>'function pair(array $list) {}']]),
            ]);
            $page = $this->get($path)->assertOk();
            if ($kind === 'code') {
                $page->assertSee('data-language="php"', false);
            } else {
                $page->assertDontSee('data-language="php"', false);
            }
        }
    }

    public function test_practice_formats_use_real_navigation_and_read_only_material(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('practice', 'examples');
        $path = '/tracks/practice/lessons/examples/practice/';
        foreach (['single_choice','multiple_choice','feature_design','production_incident','artifact_analysis','short_answer'] as $index => $type) {
            $ids[] = $this->variant($lesson, $type, 'Example '.$index);
        }
        foreach ($ids as $index => $id) {
            DB::table('question_variants')->where('id', $id)->update([
                'details' => json_encode(['artifact'=>['language'=>'php', 'content'=>'<?php echo 42;']]),
            ]);
            $page = $this->get($path.$id)->assertOk()->assertSee('Question '.($index+1).' of 6')
                ->assertSee('Review lesson')->assertSee('Copy');
            if ($index < 2) {
                $page->assertSee('Automatic grading')->assertDontSee('Edit code')->assertDontSee('Reset code');
            } else {
                $page->assertSee('Self-assessment')->assertSee('Save Draft')->assertDontSee('Show Professional Answer');
            }
        }
    }

    public function test_interview_follow_up_exhaustion_and_deadline(): void
    {
        $lesson = $this->lesson('laravel-routing', 'requests');
        $first = $this->variant($lesson, 'short_answer', 'Explain');
        $second = $this->variant($lesson, 'artifact_analysis', 'Diagnose');
        $this->actingAs(User::factory()->create())->get('/tracks/interview')->assertOk();
        $this->post('/tracks/interview', ['mode'=>'role','role'=>'laravel'])->assertSessionHas('round.current', $first);
        $this->post('/tracks/interview/next', ['variant'=>$first,'assessment'=>'review'])->assertSessionHas('round.current', $second);
        $this->post('/tracks/interview/next', ['variant'=>$second,'assessment'=>'confident'])->assertSessionMissing('round');
        $this->assertDatabaseCount('interview_results', 2);
        $this->get('/tracks/interview')->assertOk()->assertSee('1 confident');
        $this->put('/tracks/interview/bookmarks/'.$first, ['saved'=>1])->assertRedirect();
        $this->post('/tracks/interview', ['mode'=>'saved'])->assertSessionHas('round.current', $first);
        $this->post('/tracks/interview/finish')->assertSessionMissing('round');
        $this->post('/tracks/interview', ['mode'=>'timed']);
        $this->travel(11)->minutes();
        $this->post('/tracks/interview/next', ['variant'=>$first,'assessment'=>'review'])->assertSessionHas('status', 'Time is up.');
        $this->assertDatabaseCount('mcq_attempts', 0);
    }

    public function test_written_practice_is_scoped_and_reveals_an_ungraded_answer(): void
    {
        $learner = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $otherLesson = $this->lesson('web', 'responses');
        $otherTrackLesson = $this->lesson('storage', 'queries');
        $archivedLesson = $this->lesson('web', 'archived');
        DB::table('lessons')->where('id', $archivedLesson)->update(['retired_at' => now()]);

        $question = $this->variant($lesson, 'short_answer', 'Explain this request');
        $otherQuestion = $this->variant($otherLesson, 'short_answer', 'Explain another lesson');
        $archivedQuestion = $this->variant($archivedLesson, 'short_answer', 'Archived question');
        $mcq = $this->variant($lesson, 'single_choice', 'Choose a response');
        $option = $this->option($mcq, true, 'A choice');
        $this->option($mcq, false, 'Another choice');
        $this->variant($otherTrackLesson, 'short_answer', 'Storage question');

        $path = '/tracks/web/lessons/requests/practice';
        $this->get($path.'/'.$question)->assertRedirect('/login');
        $this->actingAs($learner)->get($path)->assertOk()
            ->assertSee('Explain this request')->assertDontSee('Explain another lesson')->assertSee('Choose a response');
        $this->get($path.'/'.$question)->assertOk()
            ->assertSee('Question prompt')
            ->assertDontSee('Show Professional Answer')
            ->assertDontSee('Reference answer')->assertSee('Your answer')
            ->assertSee('name="written_draft"', false);
        $this->post($path.'/'.$question.'/attempts', ['submission_id' => (string) Str::uuid(), 'options' => [$option]])->assertNotFound();
        $this->get($path.'/'.$otherQuestion)->assertNotFound();
        $this->get('/tracks/storage/lessons/requests/practice/'.$question)->assertNotFound();
        $this->get('/tracks/web/lessons/archived/practice/'.$archivedQuestion)->assertNotFound();
        $this->assertDatabaseCount('mcq_attempts', 0);
        $this->assertDatabaseCount('draft_answers', 0);
        $this->assertDatabaseCount('question_variant_drafts', 0);
    }

    public function test_written_drafts_are_opt_in_private_and_preserve_code_bytes(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $variant = $this->variant($lesson, 'artifact_analysis', 'Review the boundary');
        $choice = $this->variant($lesson, 'single_choice', 'Choose the response');
        $foreign = $this->variant($this->lesson('web', 'responses'), 'short_answer', 'Another lesson');
        DB::table('question_variants')->where('id', $variant)->update([
            'details' => json_encode(['artifact' => ['language' => 'php', 'content' => '<?php echo 1;']], JSON_THROW_ON_ERROR),
        ]);
        $base = '/tracks/web/lessons/requests/practice/';
        $path = $base.$variant;
        $draft = "\n    echo '<script>draft</script>';  \n";

        $this->put($path.'/draft', ['written_draft' => $draft])->assertRedirect('/login');
        $this->actingAs($owner)->get($path)->assertOk()->assertDontSee('Show Professional Answer');
        $this->assertDatabaseCount('question_variant_drafts', 0);
        $this->put($base.$foreign.'/draft', ['written_draft' => $draft])->assertNotFound();
        $this->put($base.$choice.'/draft', ['written_draft' => $draft])->assertNotFound();
        $this->put($path.'/draft?review=all', ['written_draft' => $draft, 'user_id' => $other->id])
            ->assertRedirect($path.'?review=all');
        $this->assertDatabaseHas('question_variant_drafts', [
            'user_id' => $owner->id, 'question_variant_id' => $variant, 'body' => $draft,
        ]);
        $this->get($path)->assertOk()->assertSee('Draft saved')->assertSee('<script>draft</script>')
            ->assertDontSee('<script>draft</script>', false);
        $this->actingAs($other)->get($path)->assertOk()->assertDontSee('draft&lt;/script&gt;', false);
        $this->put($path.'/draft', ['written_draft' => 'Separate draft'])->assertRedirect($path);
        $this->actingAs($owner)->put($path.'/draft', ['written_draft' => ''])->assertRedirect($path);
        $this->assertDatabaseMissing('question_variant_drafts', ['user_id' => $owner->id, 'question_variant_id' => $variant]);
        $this->assertDatabaseHas('question_variant_drafts', ['user_id' => $other->id, 'question_variant_id' => $variant, 'body' => 'Separate draft']);
        $this->assertDatabaseCount('mcq_attempts', 0);
        $this->assertDatabaseCount('draft_answers', 0);
    }

    public function test_choice_submission_validates_scope_and_persists_first_feedback_once(): void
    {
        $learner = User::factory()->create();
        $other = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $variant = $this->variant($lesson, 'single_choice', 'Choose a response');
        $correct = $this->option($variant, true, 'Correct text');
        $incorrect = $this->option($variant, false, 'Distractor text');
        $foreign = $this->option($this->variant($lesson, 'single_choice', 'Another response'), true, 'Foreign option');

        $path = '/tracks/web/lessons/requests/practice/'.$variant;
        $input = ['submission_id' => (string) Str::uuid(), 'options' => [$correct]];
        $this->post($path.'/attempts', $input)->assertRedirect('/login');
        $this->actingAs($learner)->get($path)->assertOk()
            ->assertSee('value="'.$correct.'"', false)
            ->assertSee('type="radio"', false)
            ->assertDontSee('Reason for Correct text')
            ->assertDontSee('Correct option')
            ->assertDontSee('Reference answer');
        $this->from($path)->post($path.'/attempts', array_replace($input, ['options' => []]))
            ->assertRedirect($path)->assertSessionHasErrors('options');
        $this->from($path)->post($path.'/attempts', array_replace($input, ['options' => [$foreign]]))
            ->assertRedirect($path)->assertSessionHasErrors('options');
        $this->from($path)->post($path.'/attempts', array_replace($input, ['options' => [$correct, $incorrect]]))
            ->assertRedirect($path)->assertSessionHasErrors('options');
        $this->assertDatabaseCount('mcq_attempts', 0);

        $response = $this->post($path.'/attempts', $input);
        $attemptId = DB::table('mcq_attempts')->value('id');
        $feedback = $path.'?attempt='.$attemptId;
        $response->assertRedirect($feedback);
        $this->post($path.'/attempts', array_replace($input, ['options' => [$incorrect]]))->assertRedirect($feedback);
        $this->assertDatabaseCount('mcq_attempts', 1);
        $this->assertDatabaseHas('mcq_attempts', ['id' => $attemptId, 'user_id' => $learner->id, 'is_correct' => true]);
        $this->assertDatabaseHas('mcq_attempt_question_option', ['mcq_attempt_id' => $attemptId, 'question_option_id' => $correct]);
        $this->get('/')->assertSee('1 assessed by quiz');
        $this->get($feedback)->assertOk()->assertSee('Correct option')->assertSee('Your selection')->assertSee('Reason for Correct text');
        $this->actingAs($other)->get($feedback)->assertNotFound();
    }

    public function test_multiple_choice_compares_the_entire_selected_set(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('web', 'requests');
        $variant = $this->variant($lesson, 'multiple_choice', 'Choose all relevant responses');
        $first = $this->option($variant, true, 'First correct text');
        $second = $this->option($variant, true, 'Second correct text');
        $incorrect = $this->option($variant, false, 'Distractor text');

        $path = '/tracks/web/lessons/requests/practice/'.$variant;
        $this->get($path)->assertOk()->assertSee('type="checkbox"', false);
        $this->from($path)->post($path.'/attempts', ['submission_id' => (string) Str::uuid(), 'options' => [$first, $first]])
            ->assertRedirect($path)->assertSessionHasErrors('options.0');
        foreach ([[$second, $first], [$first], [$first, $second, $incorrect]] as $selection) {
            $this->post($path.'/attempts', ['submission_id' => (string) Str::uuid(), 'options' => $selection])->assertRedirect();
        }
        $this->assertSame([1, 0, 0], DB::table('mcq_attempts')->orderBy('id')->pluck('is_correct')->all());
        $this->assertDatabaseCount('mcq_attempt_question_option', 6);
    }

    public function test_imported_lesson_draft_is_visible_to_its_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        DB::table('draft_answers')->insert(['lesson_id' => $lesson, 'user_id' => $owner->id, 'answer' => '<b>My draft</b>']);

        $path = '/tracks/web/lessons/requests/practice/sheet';
        $this->actingAs($owner)->get($path)->assertOk()
            ->assertSee('Saved lesson draft')->assertSee('<b>My draft</b>')->assertDontSee('<b>My draft</b>', false);
        $this->actingAs($other)->get($path)->assertOk()
            ->assertDontSee('Saved lesson draft')->assertDontSee('My draft');
        $this->assertDatabaseCount('draft_answers', 1);
    }

    public function test_legacy_artifacts_and_reference_code_render_as_escaped_material(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('web', 'requests');
        $variant = $this->variant($lesson, 'artifact_analysis', 'Review this PHP');
        DB::table('question_variants')->where('id', $variant)->update([
            'details' => json_encode([
                'context' => 'Review context',
                'artifact' => json_encode([
                    'kind' => 'code',
                    'language' => 'php',
                    'content' => '</textarea><script>Exercise</script>',
                    'requirements' => 'Keep the identifier',
                    'checks' => 'Check blank input',
                    'expected' => 'Empty value fails',
                    'localRun' => 'Legacy metadata',
                ], JSON_THROW_ON_ERROR),
            ], JSON_THROW_ON_ERROR),
            'answer' => json_encode([
                'direct' => 'Validate input at the boundary.',
                'reasoning' => 'Validate input at the boundary.',
                'detailed' => 'Check the parsed value rather than its display form.',
                'code' => '<?php echo "safe";',
            ], JSON_THROW_ON_ERROR),
        ]);
        $page = $this->get('/tracks/web/lessons/requests/practice/'.$variant)->assertOk()
            ->assertSee('Review context')->assertSee('Keep the identifier')
            ->assertSee('Check blank input')->assertSee('Empty value fails')
            ->assertSee('</textarea><script>Exercise</script>')
            ->assertDontSee('</textarea><script>Exercise</script>', false)
            ->assertDontSee('Reference code')->assertDontSee('Validate input at the boundary.');
        $this->postJson('/tracks/web/lessons/requests/practice/respond/'.$variant, [
            'action'=>'submit', 'written_draft'=>'My review',
        ])->assertOk();
        $page = $this->get('/tracks/web/lessons/requests/practice/'.$variant)->assertOk()
            ->assertSee('Show Professional Answer')->assertSee('Reference code')
            ->assertSee('<?php echo "safe";')->assertDontSee('"direct"')->assertDontSee('Legacy metadata')
            ->assertSee('data-code="application/x-httpd-php"', false);
        $this->assertSame(1, substr_count($page->getContent(), 'Validate input at the boundary.'));
        $this->assertDatabaseCount('mcq_attempts', 0);
        $this->assertDatabaseCount('draft_answers', 0);
    }

    public function test_group_practice_prefers_unseen_variants_and_keeps_views_private(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $archived = $this->lesson('web', 'archived');
        DB::table('lessons')->where('id', $archived)->update(['retired_at' => now()]);
        $this->variant($archived, 'short_answer', 'Archived');
        $first = $this->variant($lesson, 'short_answer', 'Written question');
        $second = DB::table('question_variants')->insertGetId([
            'question_id' => DB::table('question_variants')->where('id', $first)->value('question_id'),
            'prompt' => 'A curated alternative prompt',
            'answer' => 'Alternative answer',
        ]);
        $this->variant($this->lesson('storage', 'queries'), 'short_answer', 'Outside group');

        $review = '/tracks/web/groups/web/review';
        $next = $review.'/next';
        $firstPath = '/tracks/web/lessons/requests/practice/'.$first.'?review=all';
        $secondPath = '/tracks/web/lessons/requests/practice/'.$second.'?review=all';
        $this->actingAs($owner)->get($review)->assertOk()->assertSee('Start group practice')->assertSee('Review incorrect choices');
        $this->get($next)->assertRedirect($firstPath);
        $this->get($firstPath)->assertOk()->assertSee('Next group question')->assertSee('Back to group review');
        $this->get($next)->assertRedirect($secondPath);
        $this->get($secondPath)->assertOk()->assertSee('A curated alternative prompt');
        $this->get($next.'?skip='.$second)->assertRedirect($firstPath);
        $this->get('/tracks/storage/groups/web/review/next')->assertNotFound();
        $this->actingAs($other)->get($next)->assertRedirect($firstPath);
        $this->assertDatabaseCount('question_variant_views', 2);
        $this->assertDatabaseCount('mcq_attempts', 0);
    }

    public function test_incorrect_review_uses_only_the_learners_latest_result_in_the_group(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $missed = $this->variant($lesson, 'single_choice', 'Missed');
        $recovered = $this->variant($lesson, 'single_choice', 'Recovered');
        $foreign = $this->variant($this->lesson('storage', 'queries'), 'single_choice', 'Wrong group');
        $correct = $this->option($missed, true, 'Correct text');
        $this->option($missed, false, 'Distractor text');

        foreach ([[$missed, false, $owner->id], [$missed, true, $other->id], [$recovered, false, $owner->id],
            [$recovered, true, $owner->id], [$foreign, false, $owner->id]] as [$variant, $result, $userId]) {
            DB::table('mcq_attempts')->insert([
                'question_variant_id' => $variant, 'is_correct' => $result, 'user_id' => $userId,
                'answered_at' => now()->subMinute(),
            ]);
        }
        $review = '/tracks/web/groups/web/review';
        $next = $review.'/next?mode=incorrect';
        $path = '/tracks/web/lessons/requests/practice/'.$missed;
        $this->actingAs($owner)->get($next)->assertRedirect($path.'?review=incorrect');
        $this->get($path.'?review=incorrect')->assertOk()->assertSee('mode=incorrect');
        $this->post($path.'/attempts?review=incorrect', ['submission_id' => (string) Str::uuid(), 'options' => [$correct]])
            ->assertRedirectContains('review=incorrect');
        $this->get($next)->assertRedirect($review);
        $this->get($review)->assertSee('No other incorrect choices to revisit in this group.');
    }

    public function test_routine_practice_omits_duplicates_without_breaking_old_variant_links(): void
    {
        $learner = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $retained = $this->variant($lesson, 'single_choice', 'Retained question');
        $duplicate = $this->variant($lesson, 'single_choice', 'Duplicate question');
        $this->option($duplicate, true, 'Correct answer');
        $wrong = $this->option($duplicate, false, 'Wrong answer');
        DB::table('question_variants')->where('id', $duplicate)->update(['duplicate_of_variant_id' => $retained]);
        $attempt = DB::table('mcq_attempts')->insertGetId([
            'user_id' => $learner->id, 'question_variant_id' => $duplicate,
            'is_correct' => false, 'answered_at' => now(),
        ]);
        DB::table('mcq_attempt_question_option')->insert(['mcq_attempt_id' => $attempt, 'question_option_id' => $wrong]);

        $practice = '/tracks/web/lessons/requests/practice';
        $next = '/tracks/web/groups/web/review/next';
        $this->actingAs($learner)->get($practice)->assertOk()
            ->assertSee('Retained question')->assertDontSee('Duplicate question');
        $this->get($next)->assertRedirect($practice.'/'.$retained.'?review=all');
        $this->get($next.'?skip='.$retained)->assertRedirect('/tracks/web/groups/web/review');
        $this->get($next.'?mode=incorrect')->assertRedirect($practice.'/'.$duplicate.'?review=incorrect');
        $this->get($practice.'/'.$duplicate.'?attempt='.$attempt)->assertOk()
            ->assertSee('Duplicate question')->assertSee('Your selection')->assertSee('Wrong answer');
        $this->assertDatabaseCount('question_variants', 2);
        $this->assertDatabaseCount('mcq_attempts', 1);
    }

    public function test_equivalent_choice_explanations_are_preserved_behind_feedback(): void
    {
        $learner = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $retained = $this->variant($lesson, 'multiple_choice', 'Choose two checks');
        $alternate = $this->variant($lesson, 'multiple_choice', 'Choose two checks');
        DB::table('question_variants')->where('id', $alternate)->update([
            'duplicate_of_variant_id' => $retained, 'answer' => 'Additional feedback for the same checked choices.',
        ]);
        foreach ([$retained, $alternate] as $id) {
            $this->option($id, true, 'First check');
            $this->option($id, true, 'Second check');
            $this->option($id, false, 'Distractor');
        }

        $path = '/tracks/web/lessons/requests/practice/'.$retained;
        $this->actingAs($learner)->get($path)->assertOk()->assertDontSee('Additional feedback');
        $selected = DB::table('question_options')->where('question_variant_id', $retained)->where('is_correct', true)->pluck('id')->all();
        $response = $this->post($path.'/attempts', ['submission_id' => (string) Str::uuid(), 'options' => $selected])->assertRedirect();
        $this->get($response->headers->get('Location'))->assertOk()
            ->assertSee('Alternate explanation')->assertSee('Additional feedback for the same checked choices.');
        $this->assertDatabaseCount('mcq_attempts', 1);
    }

    public function test_withdrawn_choices_keep_recorded_feedback_without_accepting_new_scores(): void
    {
        $learner = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $variant = $this->variant($lesson, 'single_choice', 'Withdrawn placeholder');
        DB::table('question_variants')->where('id', $variant)->update(['withdrawal_reason' => 'rubric_placeholder']);
        $wrong = $this->option($variant, false, 'Wrong option');
        $this->option($variant, true, 'Correct option text');
        $attempt = DB::table('mcq_attempts')->insertGetId([
            'user_id' => $learner->id, 'question_variant_id' => $variant,
            'is_correct' => false, 'answered_at' => now(),
        ]);
        DB::table('mcq_attempt_question_option')->insert(['mcq_attempt_id' => $attempt, 'question_option_id' => $wrong]);

        $practice = '/tracks/web/lessons/requests/practice';
        $review = '/tracks/web/groups/web/review';
        $this->actingAs($learner)->get($practice)->assertOk()->assertDontSee('Withdrawn placeholder');
        $this->get($review.'/next?mode=incorrect')->assertRedirect($review);
        $this->get($practice.'/'.$variant)->assertOk()->assertSee('withdrawn from practice')->assertDontSee('Check answer');
        $this->get($practice.'/'.$variant.'?attempt='.$attempt)->assertOk()->assertSee('Your selection');
        $this->post($practice.'/'.$variant.'/attempts', ['submission_id' => (string) Str::uuid(), 'options' => [$wrong]])->assertGone();
        $this->assertDatabaseCount('mcq_attempts', 1);
    }

    public function test_withdrawn_scaffold_does_not_expose_an_unearned_reference(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('web', 'requests');
        $variant = $this->variant($lesson, 'artifact_analysis', 'Withdrawn scaffold');
        $other = $this->variant($lesson, 'short_answer', 'Retained written question');
        DB::table('question_variants')->where('id', $variant)->update(['withdrawal_reason' => 'scaffold_artifact']);

        $practice = '/tracks/web/lessons/requests/practice';
        $this->get($practice)->assertOk()->assertDontSee('Withdrawn scaffold')->assertSee('Retained written question');
        $this->get('/tracks/web/groups/web/review/next')->assertRedirect($practice.'/'.$other.'?review=all');
        $this->get($practice.'/'.$variant)->assertOk()->assertSee('withdrawn from practice')
            ->assertDontSee('Submit Answer')->assertDontSee('Show Professional Answer')->assertDontSee('Reference answer');
        $this->assertDatabaseCount('mcq_attempts', 0);
    }

    public function test_equivalent_written_inputs_keep_alternate_code_in_the_reference(): void
    {
        $this->actingAs(User::factory()->create());
        $lesson = $this->lesson('web', 'requests');
        $primary = $this->variant($lesson, 'artifact_analysis', 'Review a range');
        $alternate = $this->variant($lesson, 'artifact_analysis', 'Review a range');
        DB::table('question_variants')->where('id', $alternate)->update([
            'duplicate_of_variant_id' => $primary,
            'answer' => json_encode(['direct' => 'Use an exclusive upper bound.', 'code' => '<?php echo "alternate";'], JSON_THROW_ON_ERROR),
        ]);

        $practice = '/tracks/web/lessons/requests/practice';
        $this->get($practice)->assertOk()->assertSee($practice.'/'.$primary)->assertDontSee($practice.'/'.$alternate);
        $this->get($practice.'/'.$primary)->assertDontSee('Alternate explanation');
        $this->postJson($practice.'/respond/'.$primary, ['action'=>'submit','written_draft'=>'My answer'])->assertOk();
        $this->get($practice.'/'.$primary)->assertOk()
            ->assertSeeInOrder(['Show Professional Answer', 'Alternate explanation', 'Use an exclusive upper bound.', 'Reference code'])
            ->assertSee('<?php echo "alternate";');
        $this->get($practice.'/'.$alternate)->assertOk()->assertDontSee('Use an exclusive upper bound.');
        $this->assertDatabaseCount('mcq_attempts', 0);
        $this->assertDatabaseCount('draft_answers', 0);
    }

    public function test_mistakes_round_uses_the_owners_latest_grade_and_branches_to_another_family(): void
    {
        $learner = User::factory()->create();
        $lesson = $this->lesson('web', 'requests');
        $choice = $this->variant($lesson, 'single_choice', 'Choose');
        $wrong = $this->option($choice, false, 'Incorrect option');
        $right = $this->option($choice, true, 'Correct option');
        $written = $this->variant($lesson, 'short_answer', 'Explain');
        $path = '/tracks/web/lessons/requests/practice/'.$choice;
        $this->actingAs($learner)->post('/tracks/interview', ['mode'=>'mixed'])->assertSessionHas('round.current', $choice);
        $this->post($path.'/attempts', ['options'=>[$wrong], 'submission_id'=>session('round.submission')])->assertRedirect();
        $this->assertDatabaseHas('interview_results', ['user_id'=>$learner->id, 'outcome'=>'incorrect']);
        $this->post('/tracks/interview/next', ['variant'=>$choice])->assertSessionHas('round.current', $written);
        $this->post('/tracks/interview', ['mode'=>'mistakes'])->assertSessionHas('round.current', $choice);
        $this->post($path.'/attempts', ['options'=>[$right], 'submission_id'=>session('round.submission')])->assertRedirect();
        $this->post('/tracks/interview', ['mode'=>'mistakes'])->assertSessionMissing('round');
        $this->assertDatabaseCount('mcq_attempts', 2);
    }

    private function lesson(string $track, string $slug): int
    {
        $base = ['title' => 'Learning', 'position' => 1];
        $domain = DB::table('domains')->where('slug', 'learning')->value('id')
            ?? DB::table('domains')->insertGetId($base + ['slug' => 'learning']);
        $trackId = DB::table('tracks')->where('slug', $track)->value('id')
            ?? DB::table('tracks')->insertGetId($base + ['slug' => $track, 'domain_id' => $domain]);
        $group = DB::table('lesson_groups')->where('track_id', $trackId)->value('id')
            ?? DB::table('lesson_groups')->insertGetId($base + ['slug' => $track, 'track_id' => $trackId]);

        return DB::table('lessons')->insertGetId($base + [
            'slug' => $slug,
            'lesson_group_id' => $group,
            'article' => json_encode(['interview_question' => 'Lesson exercise', 'model_answer' => 'Lesson answer'], JSON_THROW_ON_ERROR),
        ]);
    }

    private function variant(int $lesson, string $type, string $title): int
    {
        $question = DB::table('questions')->insertGetId(['lesson_id' => $lesson, 'type' => $type, 'title' => $title, 'position' => 1]);

        return DB::table('question_variants')->insertGetId([
            'question_id' => $question,
            'prompt' => 'Question prompt',
            'answer' => '<script>Reference answer</script>',
        ]);
    }

    private function option(int $variant, bool $correct, string $text): int
    {
        return DB::table('question_options')->insertGetId([
            'question_variant_id' => $variant,
            'option_key' => $text,
            'text' => $text,
            'is_correct' => $correct,
            'rationale' => 'Reason for '.$text,
            'position' => 1,
        ]);
    }
}
