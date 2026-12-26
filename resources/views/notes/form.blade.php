@extends('layouts.workspace')
@section('title', $note->exists ? 'Edit note' : 'Add note')
@section('trail')<a href="{{ route('notes') }}">My Notes</a> / @endsection
@section('page')
<form method="post" id="note-form" class="nw" action="{{ $note->exists ? route('notes.update',$note) : route('notes.store') }}">
    @csrf
    @include('notes.editor',['draft'=>$note])
</form>
@endsection
