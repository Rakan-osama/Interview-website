@include('snippet-assets')
@pushOnce('editor')
    <link rel="stylesheet" href="/assets/css/notes.css?v={{filemtime(public_path('assets/css/notes.css'))}}">
@endPushOnce
@pushOnce('scripts')
    @if(isset($rows))
        <script type="module">
            const pane = document.querySelector('#notes[data-pane]');
            const load = () => {
                if (!pane || pane.hidden) return;
                observer.disconnect();
                import('/assets/notes/editor.js?v={{filemtime(public_path('assets/notes/editor.js'))}}')
                    .catch(() => pane.querySelector('.nw-status').textContent = 'Editor unavailable. Reload to retry.');
            };
            const observer = new MutationObserver(load);
            if (pane) observer.observe(pane, {attributes:true, attributeFilter:['hidden']});
            load();
        </script>
    @else
        <script type="module" src="/assets/notes/editor.js?v={{filemtime(public_path('assets/notes/editor.js'))}}"></script>
    @endif
@endPushOnce
@php
    $compact = isset($rows);
    $draft = $draft ?? new \App\Models\Note(['title'=>$lesson->title,'lesson_id'=>$lesson->id,'track_id'=>$track->id]);
    $initial = \App\Services\Notes\Workspace::snapshot($draft);
    if($draft->exists) $initial['content']=\App\Services\Notes\Convert::existing($draft);
    $initial+=['id'=>$draft->id,'revision'=>$draft->revision??0,'owner'=>auth()->id(),'draft'=>$draft->is_draft,'compact'=>$compact];
@endphp
<div class="nw {{ $compact?'compact':'' }}" data-note-root data-initial="{{json_encode($initial,JSON_UNESCAPED_SLASHES)}}">
    <div class="nw-head">
        <div class="nw-title">
            <input name="title" id="note-title" aria-label="Note title" maxlength="255" placeholder="Untitled note" value="{{ $draft->title }}">
            <div class="chips"></div>
        </div>
        <div class="nw-actions">
            <span role="status" class="nw-status"></span>
            <button type="button" data-meta><i class="bi bi-sliders"></i> Details</button>
            <button type="button" data-preview><i class="bi bi-eye"></i> Preview</button>
            <button class="primary" type="submit" aria-label="Save note"><i class="bi bi-floppy"></i> Save note</button>
        </div>
    </div>
    <div class="nw-meta" hidden>
        <label>Tags<input name="tags" list="note-tag-suggestions" data-tags="{{json_encode(App\Models\Tag::where('user_id',auth()->id())->orderBy('name')->pluck('name'))}}" placeholder="Comma-separated" value="{{implode(', ',$initial['tags'])}}"></label>
        <datalist id="note-tag-suggestions"></datalist>
        @unless($compact)
        <label>Track<select name="track_id"><option value="">General</option>
            @foreach($tracks as $t)<option value="{{$t->id}}" @selected($draft->track_id===$t->id)>{{$t->title}}</option>@endforeach
        </select></label>
        <label>Lesson<select name="lesson_id"><option value="">None</option>
            @foreach($tracks as $t)
            @foreach($lessons->get($t->id,[]) as $item)<option data-track="{{$t->id}}" value="{{$item->id}}" @selected($draft->lesson_id===$item->id)>{{$item->title}}</option>@endforeach
            @endforeach
        </select></label>
        <label>Additional lessons<select multiple name="lesson_ids" size="4">
            @foreach($tracks as $t) @foreach($lessons->get($t->id,[]) as $item)
            <option value="{{$item->id}}" @selected(in_array($item->id,$initial['lesson_ids']))>{{$t->title}} / {{$item->title}}</option>
            @endforeach @endforeach
        </select></label>
        <label>Book<select name="book_id"><option value="">None</option>
            @foreach($books as $b)<option value="{{$b->id}}" @selected($draft->book_id===$b->id)>{{$b->title}}</option>@endforeach
        </select></label>
        <label>Collection<select name="collection_id"><option value="">None</option>
            @foreach((new App\Services\Notes\LibraryQuery(auth()->user()))->folders as $c)<option value="{{$c->id}}" @selected($draft->collection_id===$c->id)>{{$c->path}}</option>@endforeach
        </select></label>
        @endunless
        <label><input type="checkbox" name="pinned" @checked($draft->pinned)> Pinned</label>
        <label><input type="checkbox" name="favorite" @checked($draft->favorite)> Favorite</label>
        <a href="{{ $draft->exists ? route('notes.show',$draft) : ($returnToLesson ?? $returnToBook ?? route('notes')) }}">Close editor</a>
    </div>
    <div role="alert" class="nw-error" hidden></div>
    <div class="nw-layout">
        <div class="nw-card">
            <div class="nw-tools" role="toolbar" aria-label="Format note"></div>
            <div class="nw-canvas"><div class="nw-block"></div><div class="nw-page"></div></div>
        </div>
        <aside class="nw-inspector" hidden></aside>
    </div>
    <div class="nw-bubble" hidden></div>
</div>
