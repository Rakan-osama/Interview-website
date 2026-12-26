@extends('layouts.workspace')
@section('title', 'My Notes')
@section('page')
@php
    $selected = $lessonId ? $groups->collapse()->firstWhere('lesson_id', $lessonId) : null;
    $current = $collections->firstWhere('id',$collection)?->name ?? $selected?->lesson?->title ?? ($lessonId ? 'Lesson notes' : null) ?? $groups->get($trackId)?->first()?->track?->title
        ?? (['pinned'=>'Pinned', 'general'=>'General', 'books'=>'Books','drafts'=>'Drafts','archive'=>'Archived','favorite'=>'Favorites'][$folder] ?? 'All notes');
    $filters = array_filter(['q'=>$search, 'tag'=>$tag,'review'=>is_string($review)?$review:'','sort'=>is_string($sort)?$sort:''], fn ($v) => $v !== '');
    $place = array_filter(['lesson'=>$lessonId, 'track'=>$trackId, 'folder'=>$folder,'collection'=>$collection]);
    $newNote = $selected?->lesson && !$selected->lesson->retired_at
        ? route('lessons.notes.create', [$selected->track->slug, $selected->lesson->slug])
        : route('notes.create', array_filter(['track'=>$trackId]));
@endphp
@if (session('note_status'))
    <p role="status" class="alert alert-success">{{ session('note_status') }}</p>
@endif
<div class="notes-layout">
    <aside class="note-folders" aria-label="Browse notes">
        <nav aria-label="Note categories">
            @foreach([['','journal-text','All notes',$counts->total],['pinned','pin-angle','Pinned',$counts->pinned ?? 0],['favorite','star','Favorites',$extra->favorite],['drafts','file-earmark','Drafts',$extra->drafts],['archive','archive','Archived',$extra->archive],['general','folder','General',$counts->general],['books','book','Books',$counts->books]] as [$key,$icon,$name,$count])
                <a href="{{ route('notes', $filters + ($key ? ['folder'=>$key] : [])) }}" @if(!$collection && !$lessonId && !$trackId && $folder === $key) aria-current="page" @endif>
                    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ $name }} <small>{{ $count }}</small>
                </a>
            @endforeach
        </nav>
        <h2 class="h6 muted mt-4 px-2">Collections</h2>
        @foreach($collections as $item)
        <a href="{{route('notes',['collection'=>$item->id])}}" @if($collection===$item->id) aria-current="page" @endif><i class="bi bi-folder"></i>{{$item->name}}</a>
        @endforeach
        <details><summary>New collection</summary>
            <form action="/notes/collections" method="post">@csrf
                <input name="name" class="form-control mb-2" aria-label="Collection name" required maxlength="80">
                <x-button>Create</x-button>
            </form>
        </details>
        @if($tagRecords->count())
        <details><summary>Tag colors</summary>
            @foreach($tagRecords as $record)
            <form method="post" action="/notes/tags/{{$record->id}}/color" class="d-flex gap-1 align-items-center py-1">@csrf
                <input aria-label="Color for {{$record->name}}" type="color" name="color" value="{{$record->color??'#5745dc'}}">
                <span class="text-truncate flex-grow-1">{{$record->name}}</span>
                <button class="btn btn-sm btn-outline-primary">Apply</button>
            </form>
            @endforeach
        </details>
        @endif
        @if($groups->isNotEmpty())
            <h2 class="h6 muted mt-4 px-2">Tracks &amp; lessons</h2>
            @foreach ($groups as $id=>$rows)
                <details @if($trackId === $id || ($lessonId && $rows->contains('lesson_id', $lessonId))) open @endif>
                    <summary>{{ $rows->first()->track->title }} ({{ $rows->sum('total') }})</summary>
                    <a href="{{ route('notes', $filters + ['track'=>$id]) }}" @if($trackId===$id) aria-current="page" @endif>All track notes</a>
                    @foreach ($rows as $row)
                        @if($row->lesson)
                            <a href="{{ route('notes', $filters + ['lesson'=>$row->lesson_id]) }}" @if($lessonId===$row->lesson_id) aria-current="page" @endif>
                                {{ $row->lesson->title }}{{ $row->lesson->retired_at ? ' (archived)' : '' }} <small>{{ $row->total }}</small>
                            </a>
                        @endif
                    @endforeach
                </details>
            @endforeach
        @endif
    </aside>
    <div class="notes-results">
        <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
            <h2 class="h4 m-0 me-auto">{{ $current }} <small class="muted">({{ $notes->total() }})</small></h2>
            @if($selected?->lesson && !$selected->lesson->retired_at)
                <a class="btn btn-outline-secondary" href="{{ route('lessons.show', [$selected->track->slug,$selected->lesson->slug]) }}#notes">Open lesson</a>
            @endif
            <a class="btn btn-outline-primary" href="{{route('notes.review',request()->only(['track','lesson','collection','review','tag','q']))}}"><i class="bi bi-check-circle"></i> Review</a>
            <a class="btn btn-primary" href="{{ $newNote }}"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add note</a>
        </div>
        <form method="get" action="{{ route('notes') }}" class="note-search mb-3">
            @foreach ($place as $key=>$value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <input aria-label="Search notes" placeholder="Search titles and content" class="form-control" name="q" type="search" value="{{ $search }}" maxlength="160">
            <select aria-label="Tag" class="form-select" name="tag">
                <option value="">All tags</option>
                @foreach ($tags as $name)
                    <option value="{{ $name }}" @selected($tag === $name)>{{ $name }}</option>
                @endforeach
            </select>
            <select aria-label="Review status" class="form-select" name="review">
                <option value="">Any review status</option><option value="revision" @selected($review==='revision')>Needs revision</option><option value="understood" @selected($review==='understood')>Understood</option>
            </select>
            <select aria-label="Sort" class="form-select" name="sort">
                <option value="">Pinned first</option><option value="recent" @selected($sort==='recent')>Recently edited</option><option value="oldest" @selected($sort==='oldest')>Oldest first</option><option value="title" @selected($sort==='title')>Title</option>
            </select>
            <x-button>Search</x-button>
            @if ($filters)
                <a class="btn btn-outline-secondary" href="{{ route('notes', $place) }}">Clear filters</a>
            @endif
        </form>
        <div class="d-flex align-items-baseline justify-content-between flex-wrap gap-2">
            <p class="small muted">{{match($sort){'recent'=>'Recently edited','oldest'=>'Oldest first','title'=>'By title',default=>'Pinned first, then recently edited'} }}</p>
            <x-view-switch target="note-list" label="Grid" icon="grid" />
        </div>
        <div class="grid-cards mb-3" id="note-list">
            @forelse ($notes as $note)
                @include('notes.card')
            @empty
                <x-empty icon="journal" :title="$filters || $place ? 'No matching notes' : 'No notes yet'" />
            @endforelse
        </div>
        {{ $notes->links() }}
    </div>
</div>
@endsection
