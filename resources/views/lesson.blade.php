@extends('layouts.workspace')
@section('title', $lesson->title)
@section('trail')<a href="{{ route('tracks.show', $track->slug) }}">{{ $track->title }}</a> / @endsection
@section('page')
<article class="reader">
    <p>{{ $lesson->objective }}</p>
    <div id="lesson-actions" class="d-flex flex-wrap gap-2 mb-3">
        <form method="post" action="{{ route('lessons.completion', [$track->slug, $lesson->slug]) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="completed" value="{{ $completed ? 0 : 1 }}">
            @if ($completed)<span class="me-2">Completed</span>@endif
            <x-button>{{ $completed ? 'Undo completion' : 'Mark as Completed' }}</x-button>
        </form>
        <form method="post" action="{{ route('lessons.bookmark', [$track->slug, $lesson->slug]) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="bookmarked" value="{{ $bookmarked ? 0 : 1 }}">
            <button type="submit" class="btn btn-outline-secondary">{{ $bookmarked ? 'Remove review bookmark' : 'Bookmark for review' }}</button>
        </form>
    </div>
    <div class="d-flex gap-3 flex-wrap mb-3">
        <a href="#practice">Practice</a><a href="#notes">My notes</a><a href="#references">References</a>
    </div>
    <x-card class="mb-3">
        @if ($definition = $content['definition'] ?? $article['explanation'] ?? null)
            <p>{{ $definition }}</p>
        @endif
        @foreach ($content['sections'] ?? [] as $section)
            <h2 class="mt-4">{{ $section['title'] }}</h2>
            @foreach ($section['paragraphs'] ?? [] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
            @if (!empty($section['bullets']))
                <ul>@foreach ($section['bullets'] as $bullet)<li>{{ $bullet }}</li>@endforeach</ul>
            @endif
        @endforeach
    </x-card>
    @foreach ($content['artifacts'] ?? [] as $example)
        <x-card class="mb-3">
            <h2>{{ $example['label'] }}</h2>
            <p>{{ $example['purpose'] }}</p>
            @php($mode = \App\Support\CodeLanguage::mode($example['language'] ?? null, $example['content']))
            @if ($mode)
                <x-code-editor :language="$example['language'] ?? null" :label="$example['label']" :code="$example['content']" />
            @else
                <p class="preserve">{{ $example['content'] }}</p>
            @endif
            @if (!empty($example['walkthrough']))
                <ol class="mt-3">@foreach ($example['walkthrough'] as $step)<li>{{ $step }}</li>@endforeach</ol>
            @endif
            @if (filled($example['expectedResult'] ?? null))
                <h3 class="h6 mt-3">Expected result</h3>
                <p class="preserve">{{ $example['expectedResult'] }}</p>
            @endif
            @if (in_array($mode, ['application/x-httpd-php', 'text/x-php'], true))
                <x-php-local-instructions />
            @endif
        </x-card>
    @endforeach
    <x-card id="practice" class="mb-3">
        <h2>Practice</h2>
        <p>{{ $article['interview_question'] }}</p>
        <label for="attempt" class="form-label">Try an answer (optional, not saved)</label>
        <textarea id="attempt" class="form-control mb-3" rows="4"></textarea>
        <details>
            <summary>Show Professional Answer</summary>
            <p class="mt-2 preserve">{{ $article['model_answer'] }}</p>
            @if (!empty($article['common_mistake']))
                <h3>Common mistake</h3><p>{{ $article['common_mistake'] }}</p>
            @endif
        </details>
        @if (filled($savedDraft))
            <details class="mt-3">
                <summary>Saved lesson draft</summary>
                <p class="mt-2 preserve">{{ $savedDraft }}</p>
            </details>
        @endif
        <a class="d-inline-block mt-3" href="{{ route('practice.index', [$track->slug, $lesson->slug]) }}">Browse practice questions</a>
    </x-card>
    <x-card id="notes" class="mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <h2 class="mb-0">My notes</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('lessons.notes.create', [$track->slug, $lesson->slug]) }}">Add note</a>
        </div>
        @if ($notes->isEmpty())
            <p class="text-body-secondary mb-0">No notes for this lesson yet.</p>
        @else
            <ul class="list-unstyled mb-0">
                @foreach ($notes as $note)
                    <li class="text-break">
                        <a href="{{ route('notes.show', $note) }}">{{ $note->title }}</a>
                        <p class="text-body-secondary">{{ Str::limit($note->body, 160) }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
    <section id="references">
        <h2>References</h2>
        <ul>
            @foreach ($references as $source)
                <li><a href="{{ $source['url'] }}" rel="noreferrer">{{ $source['title'] }}</a> {{ $source['applicable_version'] }}</li>
            @endforeach
            @foreach ($content['sections'] ?? [] as $section)
                @if(str_starts_with($section['reference'] ?? '', 'https://'))
                    <li><a href="{{ $section['reference'] }}" rel="noreferrer">{{ $section['title'] }}</a></li>
                @endif
            @endforeach
        </ul>
    </section>
    <nav aria-label="Lesson navigation" class="d-flex justify-content-between">
        @if ($previous)<a href="{{ route('lessons.show', [$track->slug, $previous]) }}">Previous lesson</a>@endif
        @if ($next)<a class="ms-auto" href="{{ route('lessons.show', [$track->slug, $next]) }}">Next lesson</a>@endif
    </nav>
</article>
@endsection
