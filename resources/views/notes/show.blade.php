@extends('layouts.workspace')
@section('title', $note->title)
@section('trail')<a href="{{ route('notes') }}">My Notes</a> / @endsection
@section('page')
@include('snippet-assets')
@push('editor')
<link rel="stylesheet" href="/assets/css/notes.css?v={{filemtime(public_path('assets/css/notes.css'))}}">
@if(request()->boolean('preview'))
<style>.rail,.bar,.nw-read-controls,.nw-outline,.nw-review,.nw-top{display:none!important}.surface{margin-left:0!important}.nw-reader article{width:100%!important;max-width:none!important}</style>
@endif
@endpush
@push('scripts')
<script type="module" src="/assets/notes/reader.js?v={{filemtime(public_path('assets/notes/reader.js'))}}"></script>
@endpush
@php
    $lesson=$note->lesson;
    $context=$lesson?->group?->track ?? $note->track;
    $related=App\Models\Note::ownedBy(auth()->user())->published()->whereKeyNot($note->id)
        ->where(function($q) use($note){
            $q->whereIn('id',DB::table('note_links')->where('note_id',$note->id)->select('target_id'))
              ->orWhereIn('id',DB::table('note_links')->where('target_id',$note->id)->select('note_id'));
            if($note->lesson_id)$q->orWhere('lesson_id',$note->lesson_id);
        })->latest('updated_at')->limit(8)->get(['id','title']);
@endphp
<div class="nw nw-reader" data-id="{{$note->id}}" data-revision="{{$note->revision}}" data-note="{{json_encode(App\Services\Notes\Workspace::snapshot($note))}}">
    <article>
        <header class="nw-read-head">
            <div class="nw-title">
                <h1 class="nw-name">{{$note->title}}</h1>
                <div class="chips">
                @foreach($note->tags as $tag)
                    <a class="chip" @if(in_array($tag->name,['php','oop','api','sql','html','css','json','http','js'])) data-abbr @endif @if($tag->color) style="border-bottom:3px solid {{$tag->color}}" @endif href="{{route('notes',['tag'=>$tag->name])}}">{{$tag->name}}</a>
                @endforeach
                @if($note->pinned)<span><i class="bi bi-pin-angle"></i> Pinned</span>@endif
                @if($note->is_draft)<span>Draft</span>@endif
                </div>
            </div>
            <div class="nw-read-controls">
                <button data-favorite aria-label="Favorite" title="Favorite" aria-pressed="{{ $note->favorite?'true':'false' }}"><i class="bi bi-star{{ $note->favorite?'-fill':'' }}"></i></button>
                <a class="btn btn-outline-primary" href="{{route('notes.edit',$note)}}"><i class="bi bi-pencil"></i> Edit note</a>
                <button data-more aria-label="More actions" title="More actions"><i class="bi bi-three-dots"></i></button>
                <button data-contents aria-label="On this page" title="On this page"><i class="bi bi-layout-sidebar-reverse"></i></button>
            </div>
        </header>
        <div class="nw-context">
            @if($note->review_status!=='new'||$note->next_review_date)
            <span>{{App\Services\Notes\LibraryIndex::STATUSES[$note->review_status]??'Not reviewed'}} @if($note->next_review_date)· Due {{$note->next_review_date}}@endif</span>
            @endif
            @foreach($note->additionalLessons as $extra)
                @if(!$extra->retired_at)<a href="{{route('lessons.show',[$extra->group->track->slug,$extra->slug])}}#notes">{{$extra->title}}</a>@endif
            @endforeach
            @if($context)<a href="{{route('tracks.show',$context->slug)}}">{{$context->title}}</a>@endif
            @if($lesson && !$lesson->retired_at)<a href="{{route('lessons.show',[$context->slug,$lesson->slug])}}#notes">{{$lesson->title}}</a>
            @elseif($lesson)<span>{{$lesson->title}} (archived)</span>@endif
            @if($note->book)<a href="{{route('books.show',$note->book)}}">{{$note->book->title}}</a>@endif
            <span>Updated {{$note->updated_at?->toFormattedDateString()}}</span>
        </div>
        <div class="nw-reading">
            @unless($note->schema_version)
                @include('notes.content')
            @endunless
        </div>
        <a href="#workspace" class="nw-top"><i class="bi bi-arrow-up"></i> Back to top</a>
    </article>
    <aside class="nw-outline">
        <div class="nw-sidehead"><strong>On this page</strong><button data-hide-contents aria-label="Collapse contents"><i class="bi bi-x-lg"></i></button></div>
        <nav aria-label="Note sections"></nav>
        @if($lesson && !$lesson->retired_at)
            <a class="nw-related" href="{{route('lessons.show',[$context->slug,$lesson->slug])}}"><i class="bi bi-book"></i> {{$lesson->title}}<small>{{$context->title}} · Open lesson ↗</small></a>
        @endif
        @if($note->schema_version && !$note->is_draft)
        <a class="primary d-block text-center" href="/notes/review?note={{$note->id}}"><i class="bi bi-check-circle"></i> Review</a>
        @endif
        @if($related->count())
            <strong class="mt-4 d-block">Related notes and backlinks</strong>
            @foreach($related as $link)<a class="d-block py-1" href="{{route('notes.show',$link)}}">{{$link->title}}</a>@endforeach
        @endif
    </aside>
    <form hidden method="post" action="{{route('notes.destroy',$note)}}" id="nw-delete">@csrf @method('DELETE')</form>
</div>
@endsection
