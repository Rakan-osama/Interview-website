<div class="d-flex flex-wrap align-items-center gap-2 small">
    @if ($note->pinned)<span><i class="bi bi-pin-angle" aria-hidden="true"></i> Pinned</span>@endif
    @if ($note->lesson?->retired_at)
        <span>{{ $note->lesson->title }} (archived)</span>
    @elseif ($note->lesson)
        <a href="{{ route('lessons.show', [$note->lesson->group->track->slug, $note->lesson->slug]) }}#notes">{{ $note->lesson->group->track->title }} / {{ $note->lesson->title }}</a>
    @elseif ($note->track)
        <a href="{{ route('tracks.show', $note->track->slug) }}">{{ $note->track->title }}</a>
    @endif
    @if ($note->book)
        <a href="{{ route('books.show', $note->book) }}">{{ $note->book->title }}</a>
    @endif
    @foreach ($note->tags as $label)
        <a class="note-tag" href="{{ route('notes', ['tag' => $label->name]) }}">{{ $label->name }}</a>
    @endforeach
    @if ($note->updated_at)
        <time class="text-body-secondary" datetime="{{ $note->updated_at->toIso8601String() }}">{{ $note->updated_at->toFormattedDateString() }}</time>
    @endif
</div>
