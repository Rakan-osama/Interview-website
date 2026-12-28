@extends('layouts.workspace')
@section('title','My Notes')
@push('editor')
{{-- Include the local layout before first paint. Filter requests only replace #catalog. --}}
@unless(request()->ajax())
<style id="notes-library-styles">{!! file_get_contents(public_path('assets/css/library.css')) !!}</style>
@endunless
@endpush
@push('scripts')
<script type="module" src="/assets/notes/catalog.js?v={{filemtime(public_path('assets/notes/catalog.js'))}}"></script>
@endpush
@section('page')
@php
    $folder=$f['folder']??'';
    $current=$folders->get($f['collection']??0);
    $trail=$lib->trail($current?->id);
    $term=$f['q']??'';
    $types=\App\Services\Notes\LibraryIndex::TYPES;
    $statuses=\App\Services\Notes\LibraryIndex::STATUSES;
    $icons=['journal-text','pin-angle','star','clock','exclamation-circle','inbox','pencil-square','check-circle','file-earmark','archive','journal','book'];
    $title=$current?->name??($lib::SMART[$f['smart']??'']??($lessons[$f['lesson']??0]??($tracks[$f['track']??0]??$lib::NAV[$folder])));
    $new=route('notes.create',array_intersect_key($f,array_flip(['track','collection','lesson'])));
    $keys=array_column($trail,'id');
    $options=['prefs'=>$prefs,'filters'=>$f,'folders'=>$folders->values(),'tags'=>$tags->values(),'tracks'=>$tracks,'lessons'=>$lessons,'languages'=>$languages,'count'=>$total];
    $chips=[];
    foreach($f as $key=>$val){
        if(in_array($key,['folder','collection','match','date','smart']))continue;
        foreach((array)$val as $v){
            $caption=match($key){
                'tags'=>'#'.($tags[$v]->name??'Missing tag'),'tag'=>'#'.$v,'track'=>$tracks[$v]??'Track','lesson'=>$lessons[$v]??'Lesson',
                'types'=>$types[$v],'status'=>$statuses[$v],'direct'=>'Direct notes only','q'=>'“'.$v.'”','review'=>'Block · '.$v,
                'favorite','pinned'=>($v?'':'Not ').$key,'from','to'=>ucfirst($f['date']??'updated').' '.$key.' '.$v,
                default=>ucfirst($key).' · '.$v
            };
            $chips[]=[$key,$v,$caption];
        }
    }
    $groups=['collection'=>$folders->pluck('path','id'),'track'=>$tracks,'lesson'=>$lessons,'tag'=>$tags->pluck('name','id'),'status'=>$statuses];
    $kindIcons=['code'=>'code-slash','table'=>'table','diagram'=>'diagram-3','flowchart'=>'diagram-2','image'=>'image','question'=>'question-circle','flashcard'=>'stack','text'=>'file-text'];
    $highlight=function($text)use($term){
        if($term==='')return e($text);
        return implode('',array_map(fn($part)=>Str::lower($part)===Str::lower($term)?'<mark>'.e($part).'</mark>':e($part),preg_split('/('.preg_quote($term,'/').')/iu',$text,-1,PREG_SPLIT_DELIM_CAPTURE)));
    };
@endphp
@section('notes-navigation')
    <button type="button" class="btn nl-toggle" data-notes-toggle aria-label="Toggle notes sidebar" aria-controls="nl-side" aria-expanded="{{$prefs['collapsed']?'false':'true'}}">
        <i class="bi bi-folder2-open" aria-hidden="true"></i><span>Folders</span><i class="bi bi-chevron-left" aria-hidden="true"></i>
    </button>
    <h1 class="nl-heading-title">Notes</h1>
@endsection
@section('notes-create')
    <a class="nl-new" href="{{$new}}" aria-label="New note"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>New note</span></a>
@endsection
<div id="catalog" data-create="{{$new}}" data-library="{{json_encode($options)}}" class="nl {{$prefs['collapsed']?'folded':''}}">
    <div class="nl-scrim" data-do="toggle"></div>
    <aside id="nl-side" aria-label="Browse notes">
        <div class="nl-mobile-actions">
            <button data-do="global" aria-label="Search workspace"><i class="bi bi-search"></i> Search</button>
            <a href="{{route('profile')}}">Profile</a>
            <form method="post" action="{{route('logout')}}">@csrf<button>Sign out</button></form>
        </div>
        <button class="nl-close" data-do="toggle" aria-label="Close"><i class="bi bi-x-lg"></i> Close</button>
        @foreach($lib::NAV as $id=>$name)
            @continue(in_array($id,['viewed','revision','edited','mastered']))
            @if($id==='drafts')
                <details data-more @if($prefs['more']||in_array($folder,['drafts','archive','books','general']))open @endif><summary>More views</summary>
            @endif
            <a class="nl-link" href="{{route('notes',$id?['folder'=>$id]:[])}}" @if(!$current&&!isset($f['smart'])&&$folder===$id)aria-current="page"@endif>
                <i class="bi bi-{{$icons[$loop->index]}}"></i>{{$name}}
                @if(isset($counts[$id]))<small>{{$counts[$id]}}</small>@endif
            </a>
        @endforeach
        </details>
        <div class="nl-section">Collections<button data-do="folder" title="New collection" aria-label="New collection"><i class="bi bi-plus-lg"></i></button></div>
        @include('notes.tree',['parent'=>null,'depth'=>0,'children'=>$folders->groupBy('parent_id')])
        @if($folders->isEmpty())<button class="nl-quiet" data-do="folder">Create a collection</button>@endif
        <div class="nl-section">Tags<button data-do="tags" aria-label="Manage tags" title="Manage tags"><i class="bi bi-gear"></i></button></div>
        @forelse($tags as $tag)
        <a class="nl-link" href="{{route('notes',['tags'=>[$tag->id]])}}"><i class="bi bi-tag" style="color:{{$tag->color?:'var(--accent)'}}"></i>#{{$tag->name}} <small>{{$tag->notes_count}}</small></a>
        @empty<button data-do="tags">Create a tag</button>@endforelse
    </aside>
    <section class="nl-results" aria-label="Note results">
        <div class="nl-tools">
            <label class="nl-search"><i class="bi bi-search"></i><input type="search" aria-label="Search notes" maxlength="160" value="{{$term}}" placeholder="Search notes, code, topics…"><kbd data-do="global" title="Search workspace">Ctrl K</kbd></label>
            <button data-do="filter" aria-label="Filter"><i class="bi bi-funnel"></i> Filter</button>
            <label class="nl-sort"><i class="bi bi-arrow-down-up"></i><select data-setting="sort" aria-label="Sort notes">@foreach(Arr::except($lib::SORT,['viewed']) as $id=>$name)<option value="{{$id}}" @selected($prefs['sort']===$id)>Sort: {{$name}}</option>@endforeach</select></label>
            <div class="nl-modes">
            @foreach(['grid'=>'grid','list'=>'list-ul','grouped'=>'layers'] as $id=>$icon)
                <button data-do="view" data-id="{{$id}}" aria-label="{{ucfirst($id)}} view" aria-pressed="{{$prefs['view']===$id?'true':'false'}}" title="{{ucfirst($id)}} view"><i class="bi bi-{{$icon}}"></i></button>
            @endforeach
            </div>
        </div>
        @if($current)
        <nav class="nl-path" aria-label="Breadcrumb"><a href="/notes">Collections</a>
            @foreach($trail as $part)<span>/</span><a @if($loop->last) aria-current="page" @endif href="{{route('notes',['collection'=>$part->id])}}">{{$part->name}}</a>@endforeach
        </nav>
        @endif
        <div class="nl-heading">
            <span class="nl-badge" style="--hue:{{$current?->color??'var(--accent)'}}"><i class="bi bi-{{$current?->icon??'journal-text'}}"></i></span>
            <h2>{{$title}}</h2><span role="status">{{$total}} {{Str::plural('note',$total)}}</span>
            <div class="nl-actions">
                <button data-do="select" aria-label="Select" title="Select notes"><i class="bi bi-check2-square"></i> Select</button>
            </div>
        </div>
        @if($chips || $prefs['view']==='grouped' || ($current && $folders->contains('parent_id',$current->id)))
        <div class="nl-chips">
            @if($current && $folders->contains('parent_id',$current->id) && empty($f['direct']))<button data-do="direct"><i class="bi bi-diagram-2"></i> Including subfolders</button>@endif
            @foreach($chips as [$k,$v,$caption])<button class="nl-chip" data-do="remove" data-id="{{$k}}" data-val="{{$v}}">{{$caption}} <i class="bi bi-x-lg"></i></button>@endforeach
            @if($chips)<button data-do="clear">Clear all</button>@endif
            @if($prefs['view']==='grouped')<select aria-label="Group notes" data-setting="group">@foreach(Arr::except($lib::GROUP,['status']) as $id=>$name)<option value="{{$id}}" @selected($prefs['group']===$id)>Group by {{$name}}</option>@endforeach</select>@endif
        </div>
        @endif
        <div class="nl-bulk" hidden>
            <label><input type="checkbox" data-page> Page</label>
            <strong data-count></strong>
            <button data-do="all">Select all matching</button>
            <button data-do="batch" aria-label="Actions">Actions <i class="bi bi-chevron-down"></i></button>
            <button data-do="cancel">Cancel</button>
        </div>
        @if(session('note_status'))<p role="status">{{session('note_status')}}</p>@endif
        @forelse($page->getCollection()->groupBy('bucket') as $bucket=>$items)
            @php
            $pinned=$bucket==='pinned';
            $label=$pinned?'Pinned':($group==='none'?($pins?'Other notes':'Notes'):($bucket==='other'?'Unassigned':($groups[$group][$bucket]??$bucket)));
            @endphp
            <details class="nl-group" open>
                <summary><i class="bi bi-{{$pinned?'pin-angle':'file-earmark-text'}}"></i>{{$label}} <span>({{$items->first()->bucket_total}})</span></summary>
                <div class="nl-cards {{$pinned?'is-pinned':''}} {{$prefs['view']==='list'?'is-list':''}}" data-bucket="{{$bucket}}">
                    @foreach($items as $note)
                        @include('notes.library-card')
                    @endforeach
                </div>
            </details>
        @empty
            <div class="nl-empty"><i class="bi bi-journal-text"></i><h3>{{$f?'No matching notes':'Your library is ready'}}</h3>
            @if($f)<p>Try a different search or choose another collection.</p><a href="/notes">All notes</a>@else<a href="{{$new}}">Create your first note</a>@endif</div>
        @endforelse
        <div class="nl-pages">{{$page->links()}}</div>
    </section>
</div>
@endsection
