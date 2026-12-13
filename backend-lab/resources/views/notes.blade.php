@extends('layouts.workspace')
@section('title', 'My Notes')
@section('page')
<div class="grid-cards mb-3">
@forelse ($notes as $note)
    <x-card><h2>{{ $note->title }}</h2><p class="muted mb-0">{{ Str::limit($note->body, 240) }}</p></x-card>
@empty
    <x-empty icon="journal" title="No notes yet" />
@endforelse
</div>
{{ $notes->links() }}
@endsection
