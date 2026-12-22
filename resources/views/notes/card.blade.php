<a class="note-item note-heading {{ $note->pinned ? 'pinned' : '' }}" href="{{ route('notes.show', $note) }}">
    <span>{{ $note->title }}</span>
    @php($preview = $note->preview())
    @if ($preview !== '')
        <span class="note-card-preview">{{ $preview }}</span>
    @endif
    <span class="note-summary">
        @foreach ($note->tags->take(2) as $tag)
            <span>#{{ $tag->name }}</span>
        @endforeach
        <span>{{ $note->updated_at?->format('M j, Y') }}</span>
    </span>
</a>
