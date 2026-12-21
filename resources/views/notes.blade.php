@extends('layouts.workspace')
@section('title', 'My Notes')
@section('page')
@if (session('note_status'))
    <p role="status" class="alert alert-success">{{ session('note_status') }}</p>
@endif
<div class="filter-strip d-flex flex-wrap gap-3 align-items-end justify-content-between mb-3">
    <form method="get" action="{{ route('notes') }}" class="d-flex flex-wrap align-items-end gap-2">
        <div>
            <label class="form-label" for="note-search">Search notes</label>
            <input id="note-search" class="form-control" name="q" type="search" value="{{ $search }}" maxlength="160">
        </div>
        <div>
            <label class="form-label" for="note-tag">Tag</label>
            <select id="note-tag" class="form-select" name="tag">
                <option value="">All tags</option>
                @foreach ($tags as $name)
                    <option value="{{ $name }}" @selected($tag === $name)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <x-button>Search</x-button>
        @if ($search !== '' || $tag !== '')
            <a class="btn btn-outline-secondary" href="{{ route('notes') }}">Clear filters</a>
        @endif
    </form>
    <a class="btn btn-primary" href="{{ route('notes.create') }}">Add note</a>
</div>
<div class="d-flex align-items-baseline justify-content-between flex-wrap gap-2">
    <h2>Pinned and recently edited</h2>
    <x-view-switch target="note-list" label="Grid" icon="grid" />
</div>
<div class="grid-cards mb-3" id="note-list">
@forelse ($notes as $note)
    <x-card class="{{ $note->pinned ? 'pinned' : '' }}">
        <h2 class="h6 text-break"><i class="bi bi-journal-text me-2" aria-hidden="true"></i><a href="{{ route('notes.show', $note) }}">{{ $note->title }}</a></h2>
        <p class="muted text-break">{{ Str::limit($note->body, 160) }}</p>
        @include('notes.metadata')
    </x-card>
@empty
    <x-empty icon="journal" :title="$search !== '' || $tag !== '' ? 'No matching notes' : 'No notes yet'" />
@endforelse
</div>
{{ $notes->links() }}
@endsection
