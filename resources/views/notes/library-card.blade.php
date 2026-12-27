@php
    $kinds=$note->kinds;
    $linked=$folders->get($note->collection_id)?->name??$note->lesson?->title??$note->track?->title??$note->book?->title;
    $color=$note->tags->first()?->color??($folders->get($note->collection_id)?->color??'#6534ca');
    $kind=collect(['flowchart','diagram','code','table','image','question','flashcard'])->first(fn($key)=>in_array($key,$kinds))??'text';
@endphp
<article class="nl-card" data-note-id="{{$note->id}}" data-revision="{{$note->revision}}" data-folder="{{$note->collection_id}}" data-archive="{{(int)$note->archived}}" data-draft="{{(int)$note->is_draft}}">
    <div class="nl-symbol" style="--hue:{{$color}}">
       <i class="bi bi-{{$kindIcons[$kind]}}"></i>
       <input type="checkbox" aria-label="Select {{$note->title}}" data-check>
    </div>
    <div class="nl-copy">
       <a class="nl-title" draggable="false" href="{{route($note->is_draft?'notes.edit':'notes.show',$note)}}">{!!$highlight($note->title)!!}</a>
       @if($note->summary!=='')<p>{!!$highlight($note->summary??'')!!}</p>@endif
    </div>
    <div class="nl-meta">
        @foreach($note->tags->take(2) as $t)
            <a class="nl-tag" style="--hue:{{$t->color?:'#365ace'}}" href="{{route('notes',['tags'=>[$t->id]])}}">#{!!$highlight($t->name)!!}</a>
        @endforeach
        @if($note->tags->count()>2)<span title="{{$note->tags->pluck('name')->join(', ')}}">+{{$note->tags->count()-2}}</span>@endif
        @if($linked && $linked!==$title)<span class="nl-linked" title="{{$linked}}">{{$linked}}</span>@endif
        @foreach($kindIcons as $key=>$icon)
        @if(in_array($key,$kinds)&&($key!=='text'||count($kinds)===1)&&!($key==='diagram'&&in_array('flowchart',$kinds)))<i class="bi bi-{{$icon}}" role="img" title="{{$types[$key]}}" aria-label="{{$types[$key]}}"></i>@endif
        @endforeach
        @if($note->updated_at)<time datetime="{{$note->updated_at->toAtomString()}}">Updated {{$note->updated_at->format('M j, Y')}}</time>@endif
    </div>
    <div class="nl-card-tools">
        <button data-do="pinned" aria-label="{{$note->pinned?'Unpin':'Pin'}}" aria-pressed="{{$note->pinned?'true':'false'}}"><i class="bi bi-pin-angle{{$note->pinned?'-fill':''}}"></i></button>
        <button data-do="favorite" aria-label="{{$note->favorite?'Remove favorite':'Favorite'}}" aria-pressed="{{$note->favorite?'true':'false'}}"><i class="bi bi-star{{$note->favorite?'-fill':''}}"></i></button>
        <button data-do="menu" aria-label="Actions for {{$note->title}}"><i class="bi bi-three-dots"></i></button>
    </div>
</article>
