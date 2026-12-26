<a class="note-item note-heading {{ $note->pinned ? 'pinned' : '' }}" href="{{ route($note->is_draft?'notes.edit':'notes.show', $note) }}">
    <span>@if($note->favorite)<i class="bi bi-star-fill text-warning" title="Favorite"></i> @endif{{ $note->title }}</span>
    @php($preview = $note->preview())
    @if ($preview !== '')
        <span class="note-card-preview">{{ $preview }}</span>
    @endif
    <span class="note-summary">
        @foreach ($note->tags->take(2) as $tag)
            <span @if($tag->color) style="border-bottom:3px solid {{$tag->color}}" @endif>#{{ $tag->name }}</span>
        @endforeach
        <span>{{ $note->updated_at?->format('M j, Y') }}</span>
    </span>
</a>
