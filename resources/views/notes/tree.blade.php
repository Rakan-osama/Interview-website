<div class="nl-tree" data-parent="{{$parent}}">
@foreach($children->get($parent??'',collect()) as $node)
    @php($open=in_array($node->id,$keys)||in_array($node->id,$prefs['expanded']))
    <div class="nl-branch" data-folder-id="{{$node->id}}">
        <div class="nl-row" @if($current?->id===$node->id)aria-current="page"@endif>
            <a class="nl-link" href="{{route('notes',['collection'=>$node->id])}}" title="{{$node->path}}"><i class="bi bi-{{$node->icon}}" style="color:{{$node->color}}"></i>{{$node->name}}<small>{{$node->total}}</small></a>
            <button data-do="folder" data-id="{{$node->id}}" title="Manage collection" aria-label="Manage {{$node->name}}"><i class="bi bi-three-dots"></i></button>
            @if($children->has($node->id))
            <button data-do="expand" data-id="{{$node->id}}" aria-label="Toggle {{$node->name}}" aria-expanded="{{$open?'true':'false'}}"><i class="bi bi-chevron-right"></i></button>
            @endif
        </div>
        @if($children->has($node->id))
            <div class="nl-nested" @if(!$open)hidden @endif>
                @include('notes.tree',['parent'=>$node->id,'depth'=>$depth+1])
            </div>
        @endif
    </div>
@endforeach
</div>
