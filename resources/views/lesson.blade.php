@extends('layouts.workspace')
@section('title', $lesson->title)
@section('trail')<a href="{{ route('tracks.show', $track->slug) }}">{{ $track->title }}</a> / @endsection
@section('page')
<div class="lesson-layout">
    <details class="lesson-panel" data-panel>
        <summary>In this track</summary>
        <nav aria-label="Track lessons">
            @foreach($navigation as $item)
                <a href="{{ route('lessons.show', [$track->slug,$item->slug]) }}" @if($item->slug === $lesson->slug) aria-current="page" @endif>{{ $item->title }}</a>
            @endforeach
        </nav>
    </details>
    <details class="lesson-panel outline" data-panel>
        <summary>On this page</summary>
        <nav aria-label="Lesson outline">
            <a href="#concept">Concept</a>
            @foreach($content['sections'] ?? [] as $section)
                <a href="#section-{{ $loop->index }}">{{ $section['title'] }}</a>
            @endforeach
            @foreach($content['artifacts'] ?? [] as $example)
                <a href="#example-{{ $loop->index }}">{{ $example['label'] }}</a>
            @endforeach
            <a href="#practice">Practice</a><a href="#notes">My notes</a><a href="#references">References</a>
        </nav>
    </details>
<article class="reader">
    <x-badge>{{ $lesson->level ?? 'Lesson' }}</x-badge>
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
    <div role="status" id="lesson-status"></div>
    <x-card id="concept" class="mb-3">
        @if ($definition = $content['definition'] ?? $article['explanation'] ?? null)
            <p>{{ $definition }}</p>
        @endif
        @foreach ($content['sections'] ?? [] as $section)
            <h2 class="mt-4" id="section-{{ $loop->index }}">{{ $section['title'] }}</h2>
            @foreach ($section['paragraphs'] ?? [] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
            @if (!empty($section['bullets']))
                <ul>@foreach ($section['bullets'] as $bullet)<li>{{ $bullet }}</li>@endforeach</ul>
            @endif
        @endforeach
    </x-card>
    @include('lesson-context')
    @foreach ($content['artifacts'] ?? [] as $example)
        <x-card id="example-{{ $loop->index }}" class="mb-3">
            <h2>{{ $lesson->slug === 'encapsulation-and-invariants-3' ? 'After · Guard each operation' : $example['label'] }}</h2>
            @if($example['purpose'] !== $lesson->objective)<p>{{ $example['purpose'] }}</p>@endif
            @php($mode = \App\Support\CodeLanguage::mode($example['language'] ?? null, $example['content']))
            @if ($mode)
                <x-code-block :language="$example['language'] ?? null" :label="$example['label']" :code="$example['content']" />
                <details class="mt-2">
                    <summary>Edit a local copy</summary>
                    <p class="muted">Edits stay in this tab. Expected output refers to the original.</p>
                    <x-code-editor :editable="true" :language="$example['language'] ?? null" :label="$example['label']" :code="$example['content']" />
                </details>
            @else
                <p class="preserve">{{ $example['content'] }}</p>
            @endif
            @if (!empty($example['walkthrough']))
                <ol class="mt-3">@foreach ($example['walkthrough'] as $step)<li>{{ $step }}</li>@endforeach</ol>
            @endif
            @if (filled($example['expectedResult'] ?? null))
                <h3 class="h6 mt-3">Expected result</h3>
                <div class="preserve output-panel">{{ $example['expectedResult'] }}</div>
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
        <form class="my-3" id="quick-note" method="post" action="{{ route('lessons.note',[$track->slug,$lesson->slug]) }}">
            @csrf
            <label for="quick-body" class="form-label">Quick note</label>
            <textarea required maxlength="20000" rows="3" name="body" id="quick-body" class="form-control">{{ old('body') }}</textarea>
            @error('body')<p class="text-danger">{{ $message }}</p>@enderror
            <x-button class="mt-2">Save note</x-button>
            <span role="status"></span>
        </form>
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
</div>
@endsection
