@extends('layouts.workspace')
@section('title', $note->exists ? 'Edit note' : 'Add note')
@section('trail')<a href="{{ route('notes') }}">My Notes</a> / @endsection
@section('page')
@php
    $field = static function (string $key, $default = ''): string {
        $value = old($key, $default);
        return is_scalar($value) ? (string) $value : '';
    };
@endphp
<x-card class="reader">
    <form method="post" action="{{ $note->exists ? route('notes.update', $note) : route('notes.store') }}">
        @csrf
        @if ($note->exists) @method('PUT') @endif
        @include('notes.editor', ['draft'=>$note])
        <div class="row g-3 my-3">
            <div class="col-sm">
                <label class="form-label" for="note-track">Track</label>
                <select class="form-select" id="note-track" name="track_id">
                    <option value="">No track selected</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->id }}" @selected($field('track_id', $note->track_id) === (string) $track->id)>{{ $track->title }}</option>
                    @endforeach
                </select>
                @error('track_id') <x-alert type="danger">{{ $message }}</x-alert> @enderror
            </div>
            <div class="col-sm">
                <label class="form-label" for="note-lesson">Lesson</label>
                <select class="form-select" id="note-lesson" name="lesson_id">
                    <option value="">No lesson selected</option>
                    @foreach ($tracks as $track)
                        @if (isset($lessons[$track->id]))
                            <optgroup data-track="{{ $track->id }}" label="{{ $track->title }}">
                                @foreach ($lessons[$track->id] as $lesson)
                                    <option value="{{ $lesson->id }}" @selected($field('lesson_id', $note->lesson_id) === (string) $lesson->id)>{{ $lesson->title }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                </select>
                @error('lesson_id') <x-alert type="danger">{{ $message }}</x-alert> @enderror
            </div>
            <div class="col-sm">
                <label for="note-book" class="form-label">Book</label>
                <select class="form-select" id="note-book" name="book_id">
                    <option value="">No book selected</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected($field('book_id', $note->book_id) === (string) $book->id)>{{ $book->title }}</option>
                    @endforeach
                </select>
                @error('book_id') <x-alert type="danger">{{ $message }}</x-alert> @enderror
            </div>
        </div>
        <x-button>Save note</x-button>
        <a class="btn btn-outline-secondary" href="{{ $note->exists ? route('notes.show', $note) : ($returnToLesson ?? $returnToBook ?? route('notes')) }}">Cancel</a>
    </form>
</x-card>
@endsection
