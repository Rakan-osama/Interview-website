<?php

namespace App\Http\Controllers;

use App\Domain\Assessment\InterviewSelection;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class InterviewController
{
    private function bank(Request $request): Builder
    {
        $filters = $request->validate([
            'engine' => 'nullable|in:mysql,mariadb,php,parquet', 'retry' => 'nullable|boolean',
            'track' => 'nullable|string|max:180', 'q' => 'nullable|string|max:120', 'type' => 'nullable|string|max:32',
            'difficulty' => 'nullable|string|max:24', 'role' => 'nullable|string|max:80',
            'saved' => 'nullable|boolean', 'question' => 'nullable|ulid',
        ]);
        $latest = DB::table('lesson_questions')->selectRaw('lesson_id, MAX(version) as v')->groupBy('lesson_id');
        $query = DB::table('lesson_questions as q')
            ->joinSub($latest, 'latest', fn ($join) => $join->on('latest.lesson_id', 'q.lesson_id')->on('latest.v', 'q.version'))
            ->join('lessons as l', 'l.id', 'q.lesson_id')->join('tracks as t', 't.id', 'l.track_id')
            ->leftJoin('question_bookmarks as b', fn ($join) => $join->on('b.lesson_question_id', 'q.id')->where('b.user_id', $request->user()->id))
            ->whereNull('l.retired_at')->where('l.legacy_key', 'not like', 'track-exam:%');
        foreach (['track' => 't.slug', 'type' => 'q.type', 'difficulty' => 'q.difficulty', 'question' => 'q.id'] as $field => $column) {
            if (filled($filters[$field] ?? null)) {
                $query->where($column, $filters[$field]);
            }
        }
        if ($engine = $filters['engine'] ?? null) {
            $host = ['mysql' => 'dev.mysql.com', 'mariadb' => 'mariadb.com', 'php' => 'www.php.net', 'parquet' => 'parquet.apache.org'][$engine];
            $query->whereIn('l.id', DB::table('content_source_links as links')
                ->join('content_sources as src', 'src.id', 'links.content_source_id')
                ->where('links.resource_type', 'lesson')->where('src.url', 'like', 'https://'.$host.'/%')->select('links.resource_id'));
        }
        switch ($request->input('mode')) {
            case 'sql':
                $query->whereIn('t.slug', ['database-performance-5','data-modeling-database-internals-30','sql-fundamentals','sql-data-modeling-20','data-warehousing']);
                break;
            case 'design':
                $query->whereIn('t.slug', ['system-design-scalability-8','architecture-domain-boundaries-31','distributed-systems-messaging-32','reliability-capacity-engineering-33']);
                break;
            case 'review':
                $query->where('q.type', 'artifact_analysis');
                break;
            case 'weakness':
                $pool = (clone $query)->pluck('q.id')->all();
                $query->whereIn('q.id', array_column((new InterviewSelection)->select($pool, $request->user()->id, 'weakness', count($pool)), 0));
                break;
        }
        if (($filters['retry'] ?? false) || $request->input('mode') === 'mistakes') {
            $query->whereIn('q.id', DB::table('interview_session_items as i')
                ->join('interview_sessions as s', 's.id', 'i.session_id')
                ->where('s.user_id', $request->user()->id)->where('i.critical_mistake', true)->select('i.lesson_question_id'));
        }
        if ($filters['saved'] ?? false) {
            $query->whereNotNull('b.user_id');
        }
        if ($role = $filters['role'] ?? null) {
            $query->whereIn('l.id', DB::table('competency_module_lesson as cm')
                ->join('competency_modules as m', 'm.id', 'cm.competency_module_id')
                ->join('competencies as c', 'c.id', 'm.competency_id')->where('c.slug', $role)->select('cm.lesson_id'));
        }
        if (filled($filters['q'] ?? null)) {
            $needle = '%'.trim($filters['q']).'%';
            $query->where(function ($q) use ($needle) {
                $q->where('q.prompt', 'like', $needle)->orWhere('l.title', 'like', $needle)
                    ->orWhere('t.title', 'like', $needle)->orWhere('l.explanation', 'like', $needle)
                    ->orWhereIn('l.id', DB::table('concept_lesson as cl')->join('concepts as c', 'c.id', 'cl.concept_id')
                        ->where('c.title', 'like', $needle)->select('cl.lesson_id'));
            });
        }

        return $query;
    }

    public function index(Request $request)
    {
        $page = $this->bank($request)->select('q.id','q.version','q.prompt','q.type','q.difficulty','l.title','l.slug','t.slug as track','b.lesson_question_id as saved')
            ->orderBy('t.position')->orderBy('l.position')->orderBy('q.position')->orderBy('q.id')->paginate(12);
        $sessions = DB::table('interview_sessions')->where('user_id', $request->user()->id)
            ->orderByRaw('ended_at IS NULL DESC')->orderByDesc('started_at')->limit(20)->get(['id','started_at','ended_at']);

        return ['data' => ['items' => $page->items(), 'pages' => $page->lastPage(), 'total' => $page->total(), 'sessions' => $sessions]];
    }

    public function bookmark(Request $request, string $question)
    {
        $request->validate(['saved' => 'required|boolean']);
        abort_unless(DB::table('lesson_questions')->where('id', $question)->exists(), 404);
        $key = ['user_id' => $request->user()->id, 'lesson_question_id' => $question];
        if ($request->boolean('saved')) {
            DB::table('question_bookmarks')->insertOrIgnore($key);
        } else {
            DB::table('question_bookmarks')->where($key)->delete();
        }

        return response()->noContent();
    }

    public function start(Request $request)
    {
        $data = $request->validate(['count' => 'required|integer|min:1|max:20', 'minutes' => 'required|integer|min:0|max:120']);
        $request->validate(['mode' => 'sometimes|in:'.implode(',', InterviewSelection::MODES), 'role' => 'required_if:mode,role|nullable|string']);
        $mode = $request->input('mode', 'topic');
        abort_if($mode === 'timed' && ! $data['minutes'], 422, 'Select a time limit.');
        $pool = $this->bank($request)->pluck('q.id')->all();
        $limit = min((int) $data['count'], count($pool));
        $ids = (new InterviewSelection)->select($pool, $request->user()->id, $mode, $mode === 'adaptive' ? 1 : $limit);
        abort_if(! $ids, 422, 'No current questions match these filters.');
        $id = (string) Str::ulid();
        DB::transaction(function () use ($request, $id, $ids, $data, $pool, $limit, $mode) {
            DB::table('interview_sessions')->insert([
                'id' => $id, 'user_id' => $request->user()->id, 'started_at' => now(),
                'deadline' => $data['minutes'] ? now()->addMinutes((int) $data['minutes']) : null,
                'filters' => json_encode($request->only('track','q','role','type','difficulty','saved','question','engine','retry') + [
                    'mode' => $mode, 'limit' => $limit, 'requested' => (int) $data['count'],
                    'pool' => $mode === 'adaptive' ? $pool : [],
                ], JSON_THROW_ON_ERROR),
            ]);
            foreach ($ids as $index => [$question, $reason]) {
                DB::table('interview_session_items')->insert(['id' => (string) Str::ulid(), 'session_id' => $id,
                    'ordinal' => $index, 'lesson_question_id' => $question, 'selection_reason' => $reason]);
            }
        });

        return response()->json(['data' => ['id' => $id]], 201);
    }

    private function owned(Request $request, string $session): Builder
    {
        return DB::table('interview_sessions')->where('id', $session)->where('user_id', $request->user()->id);
    }

    public function show(Request $request, string $session)
    {
        $run = $this->owned($request, $session)->firstOrFail();
        $items = DB::table('interview_session_items as i')->join('lesson_questions as q', 'q.id', 'i.lesson_question_id')
            ->join('lessons as l', 'l.id', 'q.lesson_id')->where('i.session_id', $session)->orderBy('ordinal')
            ->get(['i.*','q.prompt','q.artifact','q.version','q.context','q.answer','l.title']);
        $options = DB::table('question_options')->whereIn('lesson_question_id', $items->pluck('lesson_question_id'))
            ->orderBy('option_key')->get(['lesson_question_id','text','is_correct','rationale'])->groupBy('lesson_question_id');
        $settings = json_decode($run->filters, true);
        $mode = $settings['mode'] ?? 'topic';
        foreach ($items as $item) {
            $artifact = json_decode($item->artifact ?? 'null', true);
            $item->artifact = $artifact['content'] ?? null;
            $choices = $options->get($item->lesson_question_id, collect());
            $item->options = $choices->pluck('text');
            if ($mode !== 'sealed' && $item->status === 'submitted') {
                $item->followUp = json_decode($item->answer, true)['followUp'] ?? null;
            }
            if ($item->revealed_at) {
                $item->answer = json_decode($item->answer, true);
                $item->diagnosis = $item->choice_index === null ? null : $choices->get($item->choice_index)?->rationale;
                $item->solution = $choices->where('is_correct', true)->pluck('text');
                $item->rubric = DB::table('question_rubric_criteria')->where('lesson_question_id', $item->lesson_question_id)
                    ->orderBy('position')->pluck('description');
            } else {
                unset($item->answer, $item->choice_correct);
            }
            $item->review = json_decode($item->review ?? 'null', true);
        }

        return response()->json(['data' => ['items' => $items, 'mode' => $mode, 'limit' => $settings['limit'] ?? count($items),
            'requested' => $settings['requested'] ?? count($items), 'ended' => (bool) $run->ended_at,
            'deadline' => $run->deadline ? \Illuminate\Support\Carbon::parse($run->deadline)->toIso8601String() : null]])
            ->header('Cache-Control', 'private, no-store');
    }

    public function transition(Request $request, string $session, string $item)
    {
        $data = $request->validate([
            'action' => 'required|in:submit,skip,reveal,review', 'response' => 'required_if:action,submit|string|max:12000',
            'choice' => 'nullable|integer|min:0|max:100|prohibited_unless:action,submit',
            'follow' => 'nullable|string|max:6000', 'critical' => 'nullable|boolean',
            'confidence' => 'nullable|integer|min:1|max:5', 'review' => 'required_if:action,review|array|min:4|max:5|list',
            'review.*' => 'required|integer|min:0|max:4',
        ]);
        DB::transaction(function () use ($request, $session, $item, $data) {
            $run = $this->owned($request, $session)->lockForUpdate()->firstOrFail();
            $items = DB::table('interview_session_items')->where('session_id', $session);
            $current = (clone $items)->where('id', $item)->firstOrFail();
            $action = $data['action'];
            $required = ['submit' => 'unanswered', 'skip' => 'unanswered', 'reveal' => 'submitted', 'review' => 'revealed'];
            abort_if($run->ended_at || $current->status !== $required[$action], 409, 'Reload the session to see the latest response.');
            abort_if($action === 'submit' && $run->deadline && now()->gte($run->deadline), 409, 'Time expired. Skip remaining questions to finish.');
            if (filled($data['follow'] ?? null)) {
                $answer = DB::table('lesson_questions')->where('id', $current->lesson_question_id)->value('answer');
                abort_unless($action === 'reveal' && ! empty(json_decode($answer, true)['followUp']), 422);
                abort_if($run->deadline && now()->gte($run->deadline), 409, 'Time expired. Reveal without a follow-up response.');
            }
            $settings = json_decode($run->filters, true);
            $mode = $settings['mode'] ?? 'topic';
            abort_if($mode === 'sealed' && $action === 'reveal', 409, 'Finish all questions first.');
            $choice = null;
            if (isset($data['choice'])) {
                $choice = DB::table('question_options')->where('lesson_question_id', $current->lesson_question_id)
                    ->orderBy('option_key')->offset((int) $data['choice'])->first();
                abort_unless($choice, 422, 'Invalid option.');
            }
            $changes = match ($action) {
                'submit' => ['status' => 'submitted', 'response' => $data['response'], 'choice_index' => $data['choice'] ?? null,
                    'choice_correct' => $choice?->is_correct, 'confidence' => $data['confidence'] ?? null],
                'skip' => ['status' => 'skipped'],
                'reveal' => ['status' => 'revealed', 'revealed_at' => now(), 'follow_response' => $data['follow'] ?? null],
                'review' => ['status' => 'assessed', 'critical_mistake' => (int) ($current->choice_correct ?? 1) === 0 || ($data['critical'] ?? false) || min($data['review']) == 0, 'review' => json_encode(array_map('intval', $data['review']))],
            };
            (clone $items)->where('id', $item)->update($changes);
            if ($mode === 'sealed' && ! (clone $items)->where('status', 'unanswered')->exists()) {
                (clone $items)->where('status', 'submitted')->update(['status' => 'revealed', 'revealed_at' => now()]);
            }
            if ($mode === 'adaptive' && in_array($action, ['review','skip'], true)
                && (! $run->deadline || now()->lt($run->deadline))) {
                $issued = (clone $items)->pluck('lesson_question_id')->all();
                if (count($issued) < $settings['limit']) {
                    $previous = (clone $items)->where('id', $item)->first();
                    $remaining = array_diff($settings['pool'], $issued);
                    foreach ((new InterviewSelection)->select($remaining, $run->user_id, $mode, 1, $previous) as [$next,$reason]) {
                        DB::table('interview_session_items')->insert(['id' => (string) Str::ulid(), 'session_id' => $session,
                            'ordinal' => count($issued), 'lesson_question_id' => $next, 'selection_reason' => $reason]);
                    }
                }
            }
            if (! $items->whereNotIn('status', ['assessed','skipped'])->exists()) {
                $this->owned($request, $session)->update(['ended_at' => now()]);
            }
        });

        return $this->show($request, $session);
    }
}
