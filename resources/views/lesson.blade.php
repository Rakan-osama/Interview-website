@extends('layouts.workspace')
@section('title', $lesson->title)
@section('trail')<a href="{{ route('tracks.show', $track->slug) }}">{{ $track->title }}</a> / @endsection
@section('page')
<div class="lesson-layout">
    <details class="lesson-panel track-panel" data-panel>
        <summary>{{ $track->title }}</summary>
        <div class="small muted mt-2">Lesson {{ $index+1 }} of {{ $navigation->count() }}</div>
        <x-progress class="my-3" label="Track completion" :percent="intdiv($navigation->whereNotNull('finished')->count()*100,$navigation->count())" />
        <nav aria-label="Track lessons">
            @foreach($navigation as $item)
                <a class="d-flex align-items-center justify-content-between gap-2" href="{{ route('lessons.show', [$track->slug,$item->slug]) }}" @if($item->slug === $lesson->slug) aria-current="page" @endif>
                    <span class="text-break">{{ $item->title }}</span>
                    @if($item->finished || $item->slug === $lesson->slug)
                        <span class="badge rounded-pill text-success-emphasis bg-success-subtle flex-shrink-0"
                              @if($item->finished) data-lesson-done="{{ $item->slug }}" @else hidden data-pending-lesson="{{ $item->slug }}" @endif>
                            <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>Done
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </details>
    <details class="lesson-panel outline" data-panel>
        <summary>On this page</summary>
        <nav aria-label="Lesson outline"></nav>
    </details>
<article class="reader">
    <div class="d-flex align-items-start gap-2 justify-content-between">
        <h1>{{ $lesson->title }}</h1>
        <button class="btn btn-outline-secondary text-nowrap" type="button" data-focus-mode aria-pressed="false">Focus mode</button>
    </div>
    <p class="muted">{{ $lesson->level }} · {{ $track->title }} · {{ $track->domain->title }}</p>
    <div class="reading-meter" hidden>
        <progress class="completion" max="100" value="0" aria-label="Reading position"></progress>
        <span class="muted"></span>
    </div>
    <div id="lesson-actions" class="d-flex flex-wrap gap-2 mb-3">
        <form method="post" action="{{ route('lessons.completion', [$track->slug, $lesson->slug]) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="completed" value="{{ $completed ? 0 : 1 }}">
            <span class="me-2" data-completion-label @if(!$completed) hidden @endif>Completed</span>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i><span data-completion-toggle>{{ $completed ? 'Undo completion' : 'Mark as Completed' }}</span></button>
        </form>
        <form method="post" action="{{ route('lessons.bookmark', [$track->slug, $lesson->slug]) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="bookmarked" value="{{ $bookmarked ? 0 : 1 }}">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bookmark{{ $bookmarked ? '-fill' : '' }} me-1" aria-hidden="true"></i>{{ $bookmarked ? 'Remove review bookmark' : 'Bookmark for review' }}</button>
        </form>
    </div>
    <div role="status" id="lesson-status"></div>
    <x-tabs label="Lesson sections" class="lesson-tabs">
        @foreach(['learn'=>'book','examples'=>'code-slash','practice'=>'pencil-square','notes'=>'journal-text'] as $key=>$icon)
            @if($key !== 'examples' || !empty($content['artifacts']))<a href="#{{ $key }}"><i class="bi bi-{{ $icon }} d-none d-sm-inline me-2" aria-hidden="true"></i>{{ ucfirst($key) }}</a>@endif
        @endforeach
    </x-tabs>
    <section id="learn" data-pane>
    @if(isset($content['guide']))
        @include('learning.guide', ['guide'=>$content['guide']])
    @else
    <x-learning.concept :objective="$lesson->objective">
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
    </x-learning.concept>
    @include('lesson-context')
    @endif
    <section id="references" class="lesson-sources">
        <h2>References</h2>
        <ul>
            @foreach ($references as $source)
                <li><a href="{{ $source['url'] }}" rel="noreferrer">{{ $source['title'] }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a> {{ $source['applicable_version'] }}</li>
            @endforeach
            @foreach ($content['sections'] ?? [] as $section)
                @if(str_starts_with($section['reference'] ?? '', 'https://'))
                    <li><a href="{{ $section['reference'] }}" rel="noreferrer">{{ $section['title'] }}</a></li>
                @endif
            @endforeach
        </ul>
    </section>
    </section>
    <section id="examples" data-pane>
    @if(isset($content['guide']))
        <section class="concept-panel">
            <h2>Worked examples</h2>
            <p class="muted">Jump to an example in Learn. Your edits stay here while you switch tabs.</p>
            <nav class="example-index" aria-label="Example index">
                @foreach($content['artifacts'] as $example)
                    <a href="#case-{{ $example['id'] }}">
                        <span class="guide-number">{{ $loop->iteration }}</span>
                        <span>{{ $example['label'] }}<small class="muted d-block">{{ $example['purpose'] }}</small></span>
                        <i class="bi bi-arrow-right ms-auto"></i>
                    </a>
                @endforeach
            </nav>
        </section>
    @else
    @foreach ($content['artifacts'] ?? [] as $example)
        <x-card id="example-{{ $loop->index }}" class="mb-3">
            <h2>{{ $lesson->slug === 'encapsulation-and-invariants-3' ? 'After · Guard each operation' : $example['label'] }}</h2>
            @if($example['purpose'] !== $lesson->objective)<p>{{ $example['purpose'] }}</p>@endif
            @php($mode = \App\Support\CodeLanguage::mode($example['language'] ?? null, $example['content']))
            @php($sql = \App\Support\LessonSql::example($lesson->slug,$example['content'],$example['expectedResult'] ?? ''))
            @if($sql)
                <details><summary>SQLite input data and schema</summary>
                    <x-code-block language="sql" label="Setup" :code="$sql['setup']" />
                </details>
                <x-code-block language="sql" label="SQLite query" :scratch="true" :code="$sql['query']" />
                @if($sql['rows'])
                    <x-learning.results :columns="$sql['columns']" :rows="$sql['rows']" caption="Expected rows from the supplied data" />
                @elseif(str_contains($sql['query'],'?'))
                    <p>Parameters in order · {{ $lesson->slug === 'choose-an-index-from-a-workload-1' ? '7, 15' : '2025-04-10 00:00:00, 2025-04-11 00:00:00' }}</p>
                @endif
                @if(str_contains($example['content'],'EXPLAIN QUERY PLAN'))
                    <x-learning.plan :query="$sql['query']">Check the chosen index and whether the sort needs a temporary tree. The original program below checks the SQLite plan. MariaDB uses EXPLAIN.</x-learning.plan>
                @endif
                <details><summary>PHP integration and raw output</summary>
            @endif
            @if ($mode)
                <x-code-block :scratch="true" :language="$example['language'] ?? null" :label="$example['label']" :code="$example['content']" />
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
            @if($sql)</details>@endif
        </x-card>
    @endforeach
    @endif
    </section>
    @include('editor-assets')
    @include('snippet-assets')
    @include('practice.assets')
    <section data-pane id="practice" data-sheet="{{ route('practice.sheet',[$track->slug,$lesson->slug]) }}"
             data-views="{{ route('practice.views',[$track->slug,$lesson->slug]) }}">
        <p role="status">Loading practice questions…</p>
        <noscript><a href="{{ route('practice.index',[$track->slug,$lesson->slug]) }}">Browse practice questions</a></noscript>
    </section>
    <section data-pane id="notes" class="mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="m-0">My notes ({{ $notes->count() }})</h2>
            <a href="{{ route('notes', $notes->isEmpty() ? [] : ['lesson'=>$lesson->id]) }}">View in My Notes <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
        <form class="note-item mb-3" id="quick-note" method="post" action="{{ route('lessons.note',[$track->slug,$lesson->slug]) }}">
            @csrf
            @include('notes.editor', ['rows'=>7])
            <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
                <a class="btn btn-sm btn-outline-secondary" data-expand-note href="{{ route('lessons.notes.create', [$track->slug, $lesson->slug]) }}"><i class="bi bi-arrows-angle-expand" aria-hidden="true"></i> Full editor</a>
                <a class="btn btn-sm btn-link" href="{{ route('notes',['folder'=>'drafts','lesson'=>$lesson->id]) }}">Lesson drafts</a>
            </div>
        </form>
        <div class="d-grid gap-3">
            @forelse ($notes as $note)
                @include('notes.card')
            @empty
                <p class="text-body-secondary mb-0">No notes for this lesson yet.</p>
            @endforelse
        </div>
    </section>

    <nav aria-label="Lesson navigation" class="lesson-footer">
        @if ($previous)<a class="btn btn-outline-secondary" href="{{ route('lessons.show', [$track->slug, $previous]) }}">Previous lesson</a>@endif
        @if ($next)<a href="{{ route('lessons.show', [$track->slug, $next]) }}">Next lesson <i class="bi bi-arrow-right" aria-hidden="true"></i></a>@endif
        <form class="ms-auto" method="post" action="{{ route('lessons.completion', [$track->slug, $lesson->slug]) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="completed" value="1">
            <x-button name="advance" value="1"><span data-completion-advance="{{ $next ? 'Continue' : 'Return to Track' }}">{{ $completed ? ($next ? 'Continue' : 'Return to Track') : ($next ? 'Complete & Next' : 'Complete & Return to Track') }}</span></x-button>
        </form>
    </nav>
</article>
</div>
@endsection
