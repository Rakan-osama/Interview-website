@extends('layouts.workspace')
@section('title', $note->title)
@section('trail')<a href="{{ route('notes') }}">My Notes</a> / @endsection
@section('page')
@include('snippet-assets')
<article class="reader">
    <div class="mb-3">@include('notes.metadata')</div>
    <x-card class="mb-3">
        @if ($note->body_is_markdown || $note->hasImportedDocument())
            <div class="note-content text-break">{!! \App\Support\NoteMarkdown::render($note->editableBody()) !!}</div>
        @else
            <p class="preserve text-break mb-0">{{ $note->body }}</p>
        @endif
    </x-card>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('notes.edit', $note) }}">Edit note</a>
        <form method="post" action="{{ route('notes.destroy', $note) }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger">Delete note</button>
        </form>
    </div>
</article>
@endsection
