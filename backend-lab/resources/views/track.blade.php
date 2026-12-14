@extends('layouts.workspace')
@section('title', $track->title)
@section('trail')<a href="/tracks">Learning Tracks</a> / @endsection
@section('page')
<p class="muted">{{ $track->description }}</p>
@foreach ($track->groups as $group)
    @if ($group->lessons->isNotEmpty())
    <x-card class="mb-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
            <h2 class="mb-0">{{ $group->title === $track->title ? 'Lessons' : $group->title }}</h2>
            <a href="{{ route('groups.review', [$track->slug, $group->slug]) }}">Review group</a>
        </div>
        <ol class="list-group list-group-flush">
        @foreach ($group->lessons as $lesson)
            @php($state = $lesson->progress->first())
            <li class="list-group-item px-0 py-3">
                <div class="d-flex flex-wrap gap-2 justify-content-between">
                    <a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a>
                    <span class="muted">{{ $state?->completed_at ? 'Completed' : ($state?->last_opened_at ? 'In progress' : 'Not started') }}</span>
                </div>
                <a class="muted" href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}#practice">Practice</a>
            </li>
        @endforeach
        </ol>
    </x-card>
    @endif
@endforeach
@if (!$track->groups->pluck('lessons')->flatten()->count())
    <x-empty icon="archive" title="No active lessons"><a href="/tracks">Browse tracks</a></x-empty>
@endif
@if ($track->books->isNotEmpty())
    <x-card class="mt-3">
        <h2>Related books</h2>
        <ul class="mb-0">
            @foreach ($track->books as $book)
                <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
            @endforeach
        </ul>
    </x-card>
@endif
@endsection
