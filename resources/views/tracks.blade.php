@extends('layouts.workspace')
@section('title', 'Learning Tracks')
@section('page')
<form class="d-flex flex-wrap gap-2 align-items-end mb-3">
    <div><x-input name="q" label="Search tracks" type="search" :value="$search" maxlength="100" /></div>
    <x-button>Search</x-button>
    <a href="{{ route('interview') }}" class="btn btn-outline-primary">Interview practice</a>
    <a href="{{ route('labs') }}" class="btn btn-outline-primary">Practice labs</a>
</form>
<div class="grid-cards mb-3">
    @forelse ($tracks as $track)
        @php
            $completed = $track->lessons->filter(fn ($l) => $l->progress->first()?->completed_at)->count();
            $resume = $track->lessons->filter(fn ($l) => $l->progress->first()?->last_opened_at)
                ->sortByDesc(fn ($l) => $l->progress->first()->last_opened_at)->first();
            $levels = $track->lessons->pluck('level')->filter()->unique()->join(', ');
        @endphp
        <x-card class="track-card">
            <div class="muted mb-2">{{ $track->domain->title }}</div>
            <h2>{{ $track->title }}</h2>
            <p class="muted">{{ $track->description }}</p>
            <div class="mt-auto muted">Level · {{ $levels ?: 'Unassigned' }}</div>
            <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
                <span class="muted">{{ $completed }} / {{ $track->lessons->count() }} lessons</span>
                <x-button :href="$resume ? route('lessons.show', [$track->slug, $resume->slug]) : route('tracks.show', $track->slug)">{{ $resume ? 'Continue' : 'Open' }}</x-button>
            </div>
        </x-card>
    @empty
        <x-empty icon="search" title="No matching tracks"><a href="/tracks">Clear search</a></x-empty>
    @endforelse
</div>
{{ $tracks->links() }}
@endsection
