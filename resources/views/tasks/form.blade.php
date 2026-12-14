@extends('layouts.workspace')
@section('title', $task->exists ? 'Edit task' : 'Add task')
@section('trail')<a href="{{ route('tasks') }}">My Tasks</a> / @endsection
@section('page')
@php
    $field = static function (string $key, $default = ''): string {
        $value = old($key, $default);
        return is_scalar($value) ? (string) $value : '';
    };
@endphp
<x-card class="reader">
    @if ($errors->any())
        <x-alert type="danger">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </x-alert>
    @endif
    <form method="post" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}">
        @csrf
        @if ($task->exists) @method('PUT') @endif
        <label class="form-label" for="task-title">Title</label>
        <input class="form-control mb-3" id="task-title" name="title" required maxlength="255" value="{{ $field('title', $task->title) }}">
        <label class="form-label" for="task-description">Description</label>
        <textarea class="form-control mb-3" id="task-description" name="description" rows="4" maxlength="10000">{{ "\n".$field('description', $task->description) }}</textarea>
        <div class="row g-3 mb-3">
            <div class="col-sm">
                <label class="form-label" for="task-status">Status</label>
                <select class="form-select" id="task-status" name="status">
                    @foreach (\App\Enums\TaskStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($field('status', $task->status?->value ?? 'todo') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label class="form-label" for="task-priority">Priority</label>
                <select class="form-select" id="task-priority" name="priority">
                    @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                        <option value="{{ $value }}" @selected($field('priority', $task->priority ?? 'normal') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label class="form-label" for="task-due">Due date</label>
                <input type="date" class="form-control" id="task-due" name="due_date" value="{{ $field('due_date', $task->due_date?->toDateString()) }}">
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm">
                <label class="form-label" for="task-track">Track</label>
                <select class="form-select" id="task-track" name="track_id">
                    <option value="">No track selected</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->id }}" @selected($field('track_id', $task->track_id) === (string) $track->id)>{{ $track->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label class="form-label" for="task-lesson">Lesson</label>
                <select class="form-select" id="task-lesson" name="lesson_id">
                    <option value="">No lesson selected</option>
                    @foreach ($tracks as $track)
                        @if (isset($lessons[$track->id]))
                            <optgroup label="{{ $track->title }}">
                                @foreach ($lessons[$track->id] as $lesson)
                                    <option value="{{ $lesson->id }}" @selected($field('lesson_id', $task->lesson_id) === (string) $lesson->id)>{{ $lesson->title }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-sm">
                <label class="form-label" for="task-book">Book</label>
                <select class="form-select" id="task-book" name="book_id">
                    <option value="">No book selected</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected($field('book_id', $task->book_id) === (string) $book->id)>{{ $book->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <x-button>Save task</x-button>
        <a class="btn btn-outline-secondary" href="{{ $returnToBook ?? route('tasks') }}">Cancel</a>
    </form>
    @if ($task->exists)
        <form class="mt-3" method="post" action="{{ route('tasks.destroy', $task) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Delete task</button>
        </form>
    @endif
</x-card>
@endsection
