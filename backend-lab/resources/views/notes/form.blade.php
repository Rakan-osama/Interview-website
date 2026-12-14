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
        <label class="form-label" for="note-title">Title</label>
        <input class="form-control mb-2" id="note-title" name="title" required maxlength="255" value="{{ $field('title', $note->title) }}">
        @error('title') <x-alert type="danger">{{ $message }}</x-alert> @enderror
        <label class="form-label" for="note-body">Note</label>
        <textarea class="form-control mb-2" id="note-body" name="body" rows="12" required maxlength="20000" aria-describedby="note-format">{{ "\n".$field('body', $note->exists ? $note->editableBody() : '') }}</textarea>
        <p class="form-text" id="note-format">Markdown supports headings, lists, links and fenced code blocks. Use a language after the opening fence, such as <code>php</code> or <code>sql</code>.</p>
        @error('body') <x-alert type="danger">{{ $message }}</x-alert> @enderror
        <label class="form-label" for="note-tags">Tags</label>
        <input class="form-control mb-2" id="note-tags" name="tags" maxlength="600" aria-describedby="note-tag-format"
               value="{{ $field('tags', $note->exists ? $note->tags->pluck('name')->implode(', ') : '') }}">
        <p class="form-text" id="note-tag-format">Separate up to 12 tags with commas.</p>
        @error('tags') <x-alert type="danger">{{ $message }}</x-alert> @enderror
        @error('tags.*') <x-alert type="danger">{{ $message }}</x-alert> @enderror
        <div class="row g-3 mb-3">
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
                            <optgroup label="{{ $track->title }}">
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
        <div class="form-check mb-3">
            <input type="hidden" name="pinned" value="0">
            <input class="form-check-input" type="checkbox" id="note-pin" name="pinned" value="1" @checked($field('pinned', $note->pinned) === '1')>
            <label class="form-check-label" for="note-pin">Pin note</label>
        </div>
        <x-button>Save note</x-button>
        <a class="btn btn-outline-secondary" href="{{ $note->exists ? route('notes.show', $note) : ($returnToLesson ?? $returnToBook ?? route('notes')) }}">Cancel</a>
    </form>
</x-card>
@endsection
