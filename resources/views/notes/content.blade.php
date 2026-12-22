<div class="note-content text-break">
    @if ($note->body_is_markdown || $note->hasImportedDocument())
        {!! \App\Support\NoteMarkdown::render($note->editableBody()) !!}
    @else
        <p class="preserve mb-0">{{ $note->body }}</p>
    @endif
</div>
