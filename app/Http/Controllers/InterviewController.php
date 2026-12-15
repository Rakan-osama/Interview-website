<?php

namespace App\Http\Controllers;

use App\Models\McqAttempt;
use App\Models\QuestionVariant;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InterviewController extends Controller
{
    public function index(): View
    {
        return view('practice.interview', ['tracks' => Track::whereHas('lessons', fn ($q) =>
            $q->whereNull('retired_at'))->orderBy('title')->get(['id','title'])]);
    }

    public function start(Request $request): RedirectResponse
    {
        $filters = $request->validate([
            'mode' => 'required|in:mixed,timed,topic,role,mistakes',
            'track' => 'required_if:mode,topic|nullable|integer|exists:tracks,id',
            'role' => 'required_if:mode,role|nullable|in:database,laravel,platform',
            'level' => 'nullable|in:Junior,Mid-Level,Senior',
        ]);

        return $this->pick($request, [
            'filters' => $filters, 'seen' => [], 'owner' => $request->user()->id,
            'deadline' => $filters['mode'] === 'timed' ? now()->addMinutes(10)->timestamp : null,
        ]);
    }

    public function next(Request $request): RedirectResponse
    {
        $round = session('round');
        abort_unless($round && $round['owner'] === $request->user()->id
            && $round['current'] === $request->integer('variant'), 409);
        $variant = QuestionVariant::findOrFail($round['current']);
        if ($variant->question->type->isChoice()) {
            $attempt = $variant->attempts()->where('user_id', $round['owner'])
                ->where('source_key', 'practice:'.$round['owner'].':'.$variant->id.':'.$round['submission'])->firstOrFail();
            $review = !$attempt->is_correct;
        } else {
            $data = $request->validate(['assessment' => 'required|in:review,confident']);
            $review = $data['assessment'] === 'review';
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
        $query = QuestionVariant::forRoutinePractice()
            ->join('questions as q', 'q.id', '=', 'question_variants.question_id')
            ->join('lessons as l', 'l.id', '=', 'q.lesson_id')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->join('tracks as t', 't.id', '=', 'g.track_id')
            ->leftJoin('question_variant_views as v', fn ($join) => $join
                ->on('v.question_variant_id', '=', 'question_variants.id')->where('v.user_id', $round['owner']))
            ->whereNull('l.retired_at')->whereNotIn('question_variants.id', $round['seen'])
            ->select(['question_variants.id','l.id as lesson','l.slug as lesson_slug','t.slug as track_slug','q.type'])
            ->selectSub($latest, 'last_result');
        if ($filters['mode'] === 'mistakes') {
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
            $query->where('l.level', $filters['level']);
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
