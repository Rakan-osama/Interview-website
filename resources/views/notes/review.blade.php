@extends('layouts.workspace')
@section('title','Review notes')
@section('trail')<a href="{{route('notes')}}">My Notes</a> / @endsection
@section('page')
@include('snippet-assets')
@push('editor')
<link rel="stylesheet" href="/assets/css/notes.css?v={{filemtime(public_path('assets/css/notes.css'))}}">
@endpush
@push('scripts')
<script type="module" src="/assets/notes/library.js?v={{filemtime(public_path('assets/notes/library.js'))}}"></script>
@endpush
<div class="nw reader" data-cards="{{json_encode($cards)}}">
    <div class="nw-meta"></div>
    <div class="nw-rich" aria-live="polite"></div>
    {{ $page->links() }}
</div>
@endsection
