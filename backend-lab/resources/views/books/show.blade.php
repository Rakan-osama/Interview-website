@extends('layouts.workspace')
@section('title', $book->title)
@section('trail')<a href="{{ route('books') }}">Books</a> / @endsection
@section('page')
<article class="reader">
    <p class="text-body-secondary">{{ $book->author }} · {{ $book->edition }} · {{ $book->level }}</p>
    <x-card class="mb-3">
        @if ($book->summary)<p>{{ $book->summary }}</p>@endif
        @if ($book->prerequisites)
            <h2 class="h6">Prerequisites</h2>
            <p>{{ $book->prerequisites }}</p>
        @endif
        @if ($book->reason)
            <h2 class="h6">Why read it</h2>
            <p>{{ $book->reason }}</p>
        @endif
        <p class="small text-body-secondary mb-2">
            @if ($book->publisher)
                {{ $book->publisher }}
            @endif
            @if ($book->page_count)
                · {{ $book->page_count }} catalog pages
            @endif
        </p>
        <a href="{{ $book->publisher_url }}" rel="noreferrer">Publisher page</a>
    </x-card>
    @include('books.progress')
    @if ($book->tracks->isNotEmpty())
        <x-card class="mb-3">
            <h2 class="h6">Related tracks</h2>
            <ul class="mb-0">
                @foreach ($book->tracks as $track)
                    <li><a href="{{ route('tracks.show', $track->slug) }}">{{ $track->title }}</a></li>
                @endforeach
            </ul>
        </x-card>
    @endif
    @if (!empty($book->reading_plan['steps']))
        <x-card class="mb-3">
            <h2 class="h6">Suggested reading plan</h2>
            <ol class="mb-0">
                @foreach ($book->reading_plan['steps'] as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </x-card>
    @endif
    @include('books.plan')
    <x-card class="mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 class="h6 mb-0">Reading notes</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('books.notes.create', $book) }}">Add reading note</a>
        </div>
        @if ($notes->isNotEmpty())
            <ul class="mt-2 mb-0">
                @foreach ($notes as $note)
                    <li class="text-break"><a href="{{ route('notes.show', $note) }}">{{ $note->title }}</a></li>
                @endforeach
            </ul>
        @endif
    </x-card>
    <x-card class="mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 class="h6 mb-0">Reading tasks</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('books.tasks.create', $book) }}">Add reading task</a>
        </div>
        @if ($tasks->isNotEmpty())
            <ul class="mt-2 mb-0">
                @foreach ($tasks as $task)
                    <li class="text-break">
                        <a href="{{ route('tasks.edit', $task) }}">{{ $task->title }}</a>
                        <span class="small text-body-secondary">{{ $task->status->label() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</article>
@endsection
