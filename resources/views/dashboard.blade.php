@extends('layouts.workspace')
@section('title', 'Dashboard')
@section('page')
@php
    $overall = $coverage['overall'];
    $target = $study['resume'] ?? $study['next'];
    $tracks = $coverage['domains']->flatMap(fn ($domain) => $domain['tracks']->values());
    $finished = $tracks->where('status', 'Completed');
    $stage = collect($coverage['milestones'])->filter(fn ($m) => $m['total'] && !$m['reached'])->keys()->first();
    $percent = $overall['percent'] === 0 && $overall['completed']
        ? round(100 * $overall['completed'] / $overall['total'], 1)
        : $overall['percent'];
@endphp
<div class="welcome">
    <img src="/assets/backend-lab-brand/backend-lab-icon.svg" alt="" width="50" height="50">
    <div class="flex-grow-1 text-break"><h2>Welcome back, {{ $user->name }}</h2><span class="muted">Backend engineering · {{ now($zone)->format('l, j F') }}</span></div>
    <a href="#roadmap" class="signal tone-info">{{ $stage ? $stage.' learning stage' : ($overall['total'] ? 'Core curriculum complete' : 'No active lessons') }}</a>
</div>
<details class="mb-3" @if($errors->any()) open @endif>
    <summary><i class="bi bi-bullseye me-2"></i>Today's goal · {{ $user->daily_goal ? last($days)['lessons'].' / '.$user->daily_goal.' lessons' : 'Set a daily target' }}</summary>
    <form method="post" action="{{ route('dashboard.goal') }}" class="d-flex flex-wrap align-items-end gap-2 mt-2">
        @csrf @method('PUT')
        <label>Lessons per day <input class="form-control" type="number" min="1" max="100" name="daily_goal" value="{{ old('daily_goal',$user->daily_goal) }}"></label>
        <button class="btn btn-primary">Save goal</button>
        <span class="muted">Leave blank to clear.</span>
    </form>
    @error('daily_goal') <x-alert type="danger">{{ $message }}</x-alert> @enderror
</details>
<div class="stats-grid mb-3">
    <x-stat label="Completed lessons" :value="$overall['completed'].' / '.$overall['total']" tone="success" icon="check-circle" href="#coverage" />
    <x-stat label="Learning progress" :value="$percent.'%'" tone="primary" icon="graph-up-arrow" href="#roadmap" />
    <x-stat label="Remaining lessons" :value="$overall['remaining']" tone="info" icon="layers" href="/tracks" />
    <x-stat label="Open tasks" :value="$openTasks" tone="progress" icon="list-task" href="/tasks" />
</div>
<x-card class="mb-3" id="roadmap">
    <h2>Engineering roadmap</h2>
    <div class="roadmap">
        @foreach($coverage['milestones'] as $level => $m)
            <a href="{{ route('tracks', ['level'=>$level]) }}" class="{{ $m['reached'] ? 'tone-success' : ($stage === $level ? 'tone-primary' : '') }}">
                <strong>{{ $level }}</strong>
                <x-progress :percent="$m['percent']" :label="$level" />
                <small>{{ $m['completed'] }} / {{ $m['total'] }} {{ $m['reached'] ? '✓' : '' }}</small>
            </a>
        @endforeach
    </div>
    <a href="#milestones" class="small">View curriculum milestones and required topics <i class="bi bi-arrow-down"></i></a>
</x-card>
@if($target)
    <section class="study-banner mb-3">
        <div>
            <div class="small mb-2"><i class="bi bi-book me-2"></i>{{ $study['resume'] ? 'Continue learning' : 'Up next' }}</div>
            <h2 class="mb-0">{{ $target['title'] }}</h2>
        </div>
        <x-button :href="route('lessons.show', [$target['track'], $target['lesson']])">{{ $study['resume'] ? 'Resume lesson' : 'Start lesson' }} <i class="bi bi-arrow-right ms-2"></i></x-button>
    </section>
@endif
@include('dashboard.analytics')
@include('dashboard.achievements')
<x-card class="mb-3" id="coverage">
    <a class="float-end" href="/notes">Saved notes · {{ $notes }}</a>
    <h2>Learning progress</h2>
    <div class="progress my-3" role="progressbar" aria-label="Overall lesson completion percentage" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: {{ $percent }}%"></div>
    </div>
    <p>{{ $percent }}% complete</p>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <x-badge>{{ $overall['remaining'] - $overall['unstudied'] }} visited, unfinished</x-badge>
        <x-badge>{{ $overall['unstudied'] }} unvisited</x-badge>
        <x-badge>{{ $assessed }} assessed by quiz</x-badge>
    </div>
    @if ($study['next'])
        <p>Next incomplete lesson <a href="{{ route('lessons.show', [$study['next']['track'], $study['next']['lesson']]) }}">{{ $study['next']['title'] }}</a></p>
    @elseif ($overall['total'] === 0)
        <p>No active lessons are available.</p>
    @elseif ($overall['remaining'] === 0)
        <p>All active lessons are complete.</p>
    @endif
    <div class="d-flex flex-wrap gap-2">
        <x-button :href="route('tracks')">Browse tracks</x-button>
        <a class="btn btn-outline-secondary" href="{{ $showRecommendation ? route('dashboard') : route('dashboard', ['recommend' => 1]).'#next-session' }}">
            {{ $showRecommendation ? 'Hide recommendation' : 'Recommend a next session' }}
        </a>
        <a class="btn btn-outline-secondary" href="{{ route('tasks', ['suggest' => 1]) }}">Preview a task suggestion</a>
    </div>
    @if ($showRecommendation)
        <section id="next-session" class="border-top pt-3 mt-3">
            <h3 class="h6">Next-session recommendation</h3>
            @if ($recommendation)
                <p class="mb-0"><a href="{{ $recommendation['url'] }}">{{ $recommendation['title'] }}</a> · {{ $recommendation['reason'] }}</p>
            @else
                <p class="mb-0">No study or review activity is available.</p>
            @endif
        </section>
    @endif
</x-card>
<div class="row g-3">
    <div class="col-xl-7">
        @if ($coverage['domains']->isNotEmpty())
            @include('dashboard.coverage')
        @endif
    </div>
    <div class="col-xl-5">
        <x-card class="mb-3">
            <h2>Recent activity</h2>
            @forelse($recent as $entry)
                <div class="border-top py-2">
                    <a href="{{ route('lessons.show', [$entry->track,$entry->slug]) }}">{{ $entry->title }}</a>
                    <div class="muted">{{ $entry->completed_at ? 'Completed' : 'In progress' }} · Opened {{ \Illuminate\Support\Carbon::parse($entry->last_opened_at)->diffForHumans() }}</div>
                </div>
            @empty
                <p class="muted mb-0">Lessons you open will appear here.</p>
            @endforelse
            <a class="d-block mt-3" href="#review">Review bookmarks and missed questions</a>
        </x-card>
    </div>
</div>
<x-card class="mb-3">
    <h2 id="milestones">Curriculum milestones</h2>
    <p>Finish every core lesson at a level and all preceding levels to reach its milestone. Fintech has its own roadmap. These milestones measure curriculum completion.</p>
    <ul class="mb-0">
        @foreach ($coverage['milestones'] as $level => $milestone)
            <li>
                <a href="{{ route('tracks',['level'=>$level]) }}">{{ $level }} topics</a>
                @if ($milestone['total'] === 0)
                    <span class="text-body-secondary">No lessons published at this level</span>
                @else
                    <span>{{ $milestone['completed'] }} / {{ $milestone['total'] }} completed</span>
                    @if ($milestone['reached']) <span class="badge text-bg-success">Reached</span> @endif
                @endif
            </li>
        @endforeach
    </ul>
</x-card>
@include('dashboard.review')
@endsection
