@extends('layouts.workspace')
@section('title', 'Dashboard')
@section('page')
<p class="muted text-break">Signed in as {{ $user->name }}</p>
@php($overall = $coverage['overall'])
@php($target = $study['resume'] ?? $study['next'])
@if($target)
    <section class="study-banner mb-3">
        <div>
            <div class="small mb-2"><i class="bi bi-book me-2"></i>{{ $study['resume'] ? 'Continue learning' : 'Up next' }}</div>
            <h2 class="mb-0">{{ $target['title'] }}</h2>
        </div>
        <x-button :href="route('lessons.show', [$target['track'], $target['lesson']])">{{ $study['resume'] ? 'Resume lesson' : 'Start lesson' }} <i class="bi bi-arrow-right ms-2"></i></x-button>
    </section>
@endif
<div class="grid-cards dashboard-stats mb-3">
    @foreach ([['Completed lessons', $overall['completed'].' / '.$overall['total'], 'check2-circle'], ['Lessons remaining', $overall['remaining'], 'layers'], ['Open tasks', $openTasks, 'kanban'], ['Saved notes', $notes, 'journal-text']] as [$label, $value, $icon])
        <x-card>
            <div class="d-flex justify-content-between muted">{{ $label }} <i class="bi bi-{{ $icon }}"></i></div>
            <a class="metric mt-2 stretched-link text-decoration-none text-body" href="{{ [route('tracks'),route('tracks'),route('tasks'),route('notes')][$loop->index] }}" aria-label="{{ $label }} {{ $value }}">{{ $value }}</a>
        </x-card>
    @endforeach
</div>
<x-card class="mb-3">
    <h2>Learning progress</h2>
    <div class="progress my-3" role="progressbar" aria-label="Overall lesson completion percentage" aria-valuenow="{{ $overall['percent'] }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: {{ $overall['percent'] }}%"></div>
    </div>
    <p>{{ $overall['percent'] }}% complete</p>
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
    <h2>Curriculum milestones</h2>
    <p>Finish every lesson at a level and all preceding levels to reach its milestone. These milestones measure curriculum completion.</p>
    <ul class="mb-0">
        @foreach ($coverage['milestones'] as $level => $milestone)
            <li>
                <strong>{{ $level }}</strong>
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
