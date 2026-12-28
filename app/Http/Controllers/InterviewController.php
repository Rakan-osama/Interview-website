<?php

namespace App\Http\Controllers;

use App\Models\McqAttempt;
use App\Services\FintechCurriculum;
use App\Models\QuestionVariant;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InterviewController extends Controller
{
    public function index(Request $request): View
    {
        $results = DB::table('interview_results as r')->where('r.user_id', $request->user()->id);
        $history = (clone $results)->groupBy('round_id')
            ->selectRaw('round_id, MAX(recorded_at) as latest, COUNT(*) as answered,
                SUM(CASE WHEN outcome = ? THEN 1 ELSE 0 END) as correct,
                SUM(CASE WHEN outcome = ? THEN 1 ELSE 0 END) as incorrect,
                SUM(CASE WHEN outcome = ? THEN 1 ELSE 0 END) as confident,
                SUM(CASE WHEN outcome = ? THEN 1 ELSE 0 END) as review',
                ['correct', 'incorrect', 'confident', 'review'])
            ->orderByDesc('latest')->orderByDesc('round_id')->simplePaginate(5);
        $weak = (clone $results)->join('question_variants as v', 'v.id', '=', 'r.question_variant_id')
            ->join('questions as q', 'q.id', '=', 'v.question_id')
            ->join('lessons as l', 'l.id', '=', 'q.lesson_id')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->join('tracks as t', 't.id', '=', 'g.track_id')
            ->whereNull('l.retired_at')->whereNull('v.withdrawal_reason')
            ->whereIn('outcome', ['review','incorrect'])->groupBy('t.title','t.slug')
            ->selectRaw('t.slug,t.title,COUNT(*) as flags')->orderByDesc('flags')->limit(3)->get();

        $topics = DB::table('lessons as l')->join('lesson_groups as g','g.id','=','l.lesson_group_id')
            ->join('tracks as t','t.id','=','g.track_id')->where('t.slug', FintechCurriculum::SLUG)
            ->whereNull('l.retired_at')->orderBy('l.position')->get(['l.id','l.title','g.title as module','g.position']);

        return view('practice.interview', compact('history','weak','topics') + ['tracks' => Track::whereHas('lessons', fn ($q) =>
            $q->whereNull('retired_at'))->orderBy('title')->get(['id','title'])]);
    }

    public function bookmark(Request $request, QuestionVariant $variant): RedirectResponse
    {
        abort_if($variant->isWithdrawn() || $variant->question->lesson->retired_at, 404);
        $request->validate(['saved'=>'required|boolean']);
        $key = ['user_id'=>$request->user()->id, 'question_variant_id'=>$variant->id];
        if ($request->boolean('saved')) {
            abort_if(app(\App\Support\PracticeIdeas::class)->archived($variant->question->lesson, $variant), 410);
            DB::table('question_bookmarks')->insertOrIgnore($key);
        } else {
            DB::table('question_bookmarks')->where($key)->delete();
        }

        return back();
    }

    public function finish(Request $request): RedirectResponse
    {
        $request->session()->forget('round');

        return to_route('interview')->with('status', 'Round ended. Recorded answers are in your history.');
    }

    public function start(Request $request): RedirectResponse
    {
        $filters = $request->validate([
            'mode' => 'required|in:mixed,timed,topic,role,mistakes,saved,fintech',
            'module'=>'nullable|integer|between:1,32',
            'topic'=>'nullable|integer|min:1',
            'status'=>'nullable|in:answered,unanswered,missed,saved',
            'format'=>'nullable|in:single_choice,multiple_choice,short_answer,feature_design,artifact_analysis,production_incident',
            'track' => 'required_if:mode,topic|nullable|integer|exists:tracks,id',
            'role' => 'required_if:mode,role|nullable|in:database,laravel,platform',
            'level' => 'nullable|in:Junior,Mid-Level,Senior',
        ]);

        return $this->pick($request, [
            'id' => (string) Str::uuid(), 'filters' => $filters, 'seen' => [], 'owner' => $request->user()->id,
            'deadline' => $filters['mode'] === 'timed' ? now()->addMinutes(10)->timestamp : null,
        ]);
    }

    public function next(Request $request): RedirectResponse
    {
        $round = session('round');
        abort_unless($round && $round['owner'] === $request->user()->id
            && $round['current'] === $request->integer('variant'), 409);
        if ($round['deadline'] && now()->timestamp >= $round['deadline']) {
            return $this->pick($request, $round);
        }
        $variant = QuestionVariant::findOrFail($round['current']);
        if ($variant->question->type->isChoice()) {
            $attempt = $variant->attempts()->where('user_id', $round['owner'])
                ->where('source_key', 'practice:'.$round['owner'].':'.$variant->id.':'.$round['submission'])->firstOrFail();
            $review = !$attempt->is_correct;
        } else {
            $data = $request->validate(['assessment' => 'required|in:review,confident']);
            $review = $data['assessment'] === 'review';
            $round['id'] ??= (string) Str::uuid();
            DB::table('interview_results')->insertOrIgnore([
                'user_id'=>$round['owner'], 'question_variant_id'=>$variant->id,
                'round_id'=>$round['id'], 'outcome'=>$data['assessment'], 'recorded_at'=>now(),
            ]);
        }

        return $this->pick($request, $round, $review);
    }

    private function pick(Request $request, array $round, bool $review = false): RedirectResponse
    {
        if ($round['deadline'] && now()->timestamp >= $round['deadline']) {
            $request->session()->forget('round');
            return to_route('interview')->with('status', 'Time is up.');
        }
        $filters = $round['filters'];
        $latest = McqAttempt::select('is_correct')->where('user_id', $round['owner'])
            ->whereColumn('mcq_attempts.question_variant_id', 'question_variants.id')
            ->orderByDesc('answered_at')->orderByDesc('id')->limit(1);
        $query = QuestionVariant::forRoutinePractice(null, true)
            ->join('questions as q', 'q.id', '=', 'question_variants.question_id')
            ->join('lessons as l', 'l.id', '=', 'q.lesson_id')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->join('tracks as t', 't.id', '=', 'g.track_id')
            ->leftJoin('question_variant_views as v', fn ($join) => $join
                ->on('v.question_variant_id', '=', 'question_variants.id')->where('v.user_id', $round['owner']))
            ->whereNull('l.retired_at')->whereNotIn('question_variants.id', $round['seen'])
            ->select(['question_variants.id','l.id as lesson','l.slug as lesson_slug','t.slug as track_slug','q.type'])
            ->selectSub($latest, 'last_result');
        if ($filters['mode'] === 'fintech') {
            $query->where('t.slug', FintechCurriculum::SLUG);
            foreach (['module'=>'g.position','topic'=>'l.id','format'=>'q.type'] as $key=>$column) {
                if (!empty($filters[$key])) {
                    $query->where($column, $filters[$key]);
                }
            }
            $status = $filters['status'] ?? null;
            if ($status === 'missed') {
                $query->where($latest,false);
            } elseif ($status === 'saved') {
                $query->whereIn('question_variants.id', DB::table('question_bookmarks')
                    ->where('user_id',$round['owner'])->select('question_variant_id'));
            } elseif ($status) {
                $query->leftJoin('question_variant_drafts as d', fn ($join) => $join
                    ->on('d.question_variant_id','=','question_variants.id')->where('d.user_id',$round['owner']));
                $query->whereRaw('COALESCE(d.submitted_at, ('.$latest->toSql().')) IS '
                    .($status === 'answered' ? 'NOT ' : '').'NULL', $latest->getBindings());
            }
        } elseif ($filters['mode'] === 'saved') {
            $query->whereIn('question_variants.id', DB::table('question_bookmarks')
                ->where('user_id', $round['owner'])->select('question_variant_id'));
        } elseif ($filters['mode'] === 'mistakes') {
            $query->where($latest, false);
        } elseif ($filters['mode'] === 'topic') {
            $query->where('t.id', $filters['track']);
        } elseif ($filters['mode'] === 'role') {
            $prefixes = match ($filters['role']) {
                'database' => ['sql-', 'data-', 'database-'],
                'laravel' => ['laravel-'],
                'platform' => ['reliability-', 'distributed-', 'system-design-', 'delivery-'],
            };
            $query->where(function ($query) use ($prefixes) {
                foreach ($prefixes as $prefix) {
                    $query->orWhere('t.slug', 'like', $prefix.'%');
                }
            });
        }
        if (!empty($filters['level'])) {
            $query->whereRaw('CASE WHEN t.slug = ? THEN q.difficulty ELSE l.level END = ?',
                [FintechCurriculum::SLUG, $filters['level']]);
        }
        if (isset($round['lesson'])) {
            $query->orderByRaw('CASE WHEN l.id = ? THEN ? ELSE ? END', [$round['lesson'], $review ? 0 : 1, $review ? 1 : 0])
                ->orderByRaw('CASE WHEN q.type = ? THEN 1 ELSE 0 END', [$round['type']]);
        }
        $next = $query->orderByRaw('CASE WHEN last_result = 0 THEN 0 WHEN v.viewed_at IS NULL AND last_result IS NULL THEN 1 ELSE 2 END')
            ->orderBy('v.viewed_at')->orderBy('question_variants.id')->first();
        if (!$next) {
            $request->session()->forget('round');
            return to_route('interview')->with('status', 'No more matching questions. Change filters or start a new round.');
        }
        $round['seen'][] = $next->id;
        $round['current'] = $next->id;
        $round['lesson'] = $next->lesson;
        $round['type'] = $next->type;
        $round['submission'] = (string) \Illuminate\Support\Str::uuid();
        $request->session()->put('round', $round);

        return to_route('practice.show', [$next->track_slug, $next->lesson_slug, $next->id]);
    }
}
