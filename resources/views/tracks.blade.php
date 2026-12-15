@extends('layouts.workspace')
@section('title', 'Learning Tracks')
@section('page')
<x-card class="mb-3">
    <form class="d-flex flex-wrap gap-3 align-items-end">
        <div class="flex-grow-1"><x-input name="q" label="Find a track or lesson" type="search" :value="$search" maxlength="100" /></div>
        @foreach (['level' => ['Junior','Mid-Level','Senior'], 'status' => ['unvisited','visited','completed']] as $field => $choices)
            <div>
                <label class="form-label" for="{{ $field }}">{{ ucfirst($field) }}</label>
                <select class="form-select" name="{{ $field }}" id="{{ $field }}">
                    <option value="">All {{ $field === 'level' ? 'levels' : 'lessons' }}</option>
                    @foreach ($choices as $choice)
                        <option value="{{ $choice }}" @selected($$field === $choice)>{{ ucfirst($choice) }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <x-button>Search</x-button>
        <a class="btn btn-outline-secondary" href="{{ route('tracks') }}">Clear filters</a>
    </form>
</x-card>
@php($filtered = $search !== '' || $level || $status)
@forelse($domains as $domain => $tracks)
    <x-card class="mb-3">
        <details class="catalog-domain" @if($filtered || $loop->first) open @endif>
            <summary class="fw-semibold">{{ $domain }} <x-badge>{{ $tracks->count() }} {{ Str::plural('track',$tracks->count()) }}</x-badge></summary>
            @foreach ($tracks as $row)
                @php($track = $row['track'])
                <details class="catalog-track border-top mt-3 pt-3" @if($search !== '') open @endif>
                    <summary>
                        <strong>{{ $track->name }}</strong>
                        <span class="muted">{{ $row['completed'] }} / {{ $row['total'] }} lessons</span>
                        <x-progress class="mt-2" :label="$track->name" :percent="intdiv($row['completed']*100,$row['total'])" />
                    </summary>
                    <p class="muted mt-3">{{ $track->description }}</p>
                    <a href="{{ route('tracks.show',$track->track) }}">Open track</a>
                    @if($row['resume'])
                        <a class="ms-3" href="{{ route('lessons.show', [$track->track,$row['resume']->slug]) }}">Continue</a>
                    @endif
                    <ul class="list-unstyled mt-3 mb-0">
                        @foreach($row['matches'] as $lesson)
                            <li class="d-flex flex-wrap gap-2 border-top py-2">
                                <a class="me-auto" href="{{ route('lessons.show',[$track->track,$lesson->slug]) }}">{{ $lesson->title }}</a>
                                <span class="muted">{{ $lesson->level }}</span>
                                <x-badge>{{ ucfirst($lesson->state) }}</x-badge>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </details>
    </x-card>
@empty
    <x-empty icon="search" title="No matching tracks or lessons"><a href="{{ route('tracks') }}">Clear search</a></x-empty>
@endforelse
@endsection
