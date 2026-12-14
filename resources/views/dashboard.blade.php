@extends('layouts.workspace')
@section('title', 'Dashboard')
@section('page')
@php($overall = $coverage['overall'])
<p class="muted">Signed in as {{ $user->name }}</p>
<div class="grid-cards mb-3">
    @foreach ([['Completed lessons', $overall['completed'].' / '.$overall['total'], 'check2-circle'], ['Lessons remaining', $overall['remaining'], 'layers'], ['Open tasks', $openTasks, 'kanban'], ['Saved notes', $notes, 'journal-text']] as [$label, $value, $icon])
        <x-card>
            <div class="d-flex justify-content-between muted">{{ $label }} <i class="bi bi-{{ $icon }}"></i></div>
            <div class="metric mt-2">{{ $value }}</div>
        </x-card>
    @endforeach
</div>
<x-card class="mb-3">
    <h2>Continue learning</h2>
    <div class="progress my-3" role="progressbar" aria-label="Overall lesson completion percentage" aria-valuenow="{{ $overall['percent'] }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: {{ $overall['percent'] }}%"></div>
    </div>
    <p>{{ $overall['percent'] }}% complete</p>
    @if ($study['resume'])
        <p>Resume <a href="{{ route('lessons.show', [$study['resume']['track'], $study['resume']['lesson']]) }}">{{ $study['resume']['title'] }}</a></p>
    @endif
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
@if ($coverage['domains']->isNotEmpty())
    @include('dashboard.coverage')
@endif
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
