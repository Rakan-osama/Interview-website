@extends('layouts.workspace')
@section('title', $variant->displayTitle())
@section('trail')<a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a> / @endsection
@section('page')
<article class="reader practice-reader">
    @php($round = session('round.current') === $variant->id)
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <x-badge>{{ $presentation['format'] }}</x-badge>
        @unless($variant->isWithdrawn())
            <form method="post" action="{{ route('interview.bookmark',$variant) }}">
                @csrf @method('PUT')
                <button class="btn btn-outline-secondary btn-sm" name="saved" value="{{ (int)!$saved }}">
                    <i class="bi bi-bookmark{{ $saved ? '-fill' : '' }}"></i> {{ $saved ? 'Remove bookmark' : 'Bookmark question' }}
                </button>
            </form>
        @endunless
        <span>{{ $lesson->title }}</span>
        <span class="muted">{{ $variant->question->difficulty ?? $lesson->level }}</span>
        @if($round)
            <strong class="ms-auto">Round question {{ count(session('round.seen', [])) }}</strong>
        @elseif($position !== false)
            <strong class="ms-auto">Question {{ $position+1 }} of {{ $sequence->count() }}</strong>
            <x-progress label="Question position" :percent="intdiv(($position+1)*100,$sequence->count())" />
        @endif
    </div>
    @if(session('round.current') === $variant->id && session('round.deadline'))
        <p>Round ends at {{ gmdate('H:i:s', session('round.deadline')) }} UTC</p>
    @endif
    <x-card class="mb-3">
        <p class="small text-body-secondary">{{ $variant->question->type->isChoice() ? 'Automatic grading' : 'Self-assessment' }}</p>
        <p class="preserve">{{ $presentation['prompt'] }}</p>
        @php($coding = $card['type'] === 'Coding' && !$variant->isWithdrawn())
        @include('practice.material', ['inline'=>$coding, 'kind'=>$card['type'], 'starter'=>$card['starter']])
        @if($lesson->slug === 'two-sum-with-stable-indices-0' && !$variant->question->type->isChoice())
            <a class="d-inline-block mb-3" href="{{ route('labs',['program'=>3]) }}">Open Two Sum test cases</a>
        @endif
        @if(!$variant->isWithdrawn())
            @switch($presentation['format'])
                @case('System design')
                    <p>Cover requirements, API boundaries, storage, expected load and one failure path. Compare two design choices.</p>
                    @break
                @case('Incident response')
                    <p>Separate observations from hypotheses. Describe mitigation, verification and follow-up.</p>
                    @break
                @case('Output prediction')
                    <p>Trace each operation in order before predicting the result.</p>
                    @break
                @case('SQL analysis')
                    <p>Check row counts, NULL handling and ordering before comparing results.</p>
                    @break
            @endswitch
        @endif
        @if ($variant->isWithdrawn() && !$attempt)
            <p class="mb-0">This question has been withdrawn from practice.</p>
        @endif
        @if ($variant->question->type->isChoice())
            @if (!$variant->isWithdrawn() || $attempt)
                @include('practice.choice')
            @endif
        @elseif($coding || ($track->slug === \App\Services\FintechCurriculum::SLUG && !$variant->isWithdrawn()))
            @include('snippet-assets')
            @include('practice.assets')
            <div data-single-practice class="sheet-question" data-kind="{{ $card['type'] }}">
                @include('practice.response', [
                    'kind'=>$card['type'], 'starter'=>$card['starter'], 'language'=>$card['artifact']['language'] ?? 'text',
                    'body'=>$draft, 'id'=>$variant->id,
                    'respond'=>route('practice.respond',[$track->slug,$lesson->slug,$variant->id]),
                ])
            </div>
        @else
            @unless ($variant->isWithdrawn())
                @include('practice.written-draft')
            @endunless
            <details>
                <summary>Show Professional Answer</summary>
                @include('practice.reference', ['referenceAnswer' => $presentation['reference']])
                @unless($presentation['generic'])
                    @include('practice.alternate-feedback')
                @endunless
            </details>
        @endif
    </x-card>
    @if(session('round.current') === $variant->id)
        <form class="mb-3" method="post" action="{{ route('interview.next') }}">
            @csrf
            <input type="hidden" name="variant" value="{{ $variant->id }}">
            @if(!$variant->question->type->isChoice())
                <h2>Self-assessment</h2>
                <p>Compare your answer with the reference. Did you explain the mechanism, test an edge case and justify a trade-off?</p>
                <button class="btn btn-outline-primary" name="assessment" value="review">Review this topic</button>
                <button class="btn btn-primary" name="assessment" value="confident">Confident · Continue</button>
            @elseif($attempt)
                <x-button>Next interview question</x-button>
            @endif
            <a href="{{ route('interview') }}">Round settings</a>
        </form>
        <form method="post" action="{{ route('interview.finish') }}" class="mb-3">
            @csrf
            <button class="btn btn-outline-secondary">End round and view results</button>
        </form>
    @endif
    <nav class="d-flex flex-wrap gap-3" aria-label="Practice navigation">
        @if(!$round && !$reviewMode && $position !== false)
            @foreach ([-1 => 'Previous question', 1 => 'Next question'] as $offset => $name)
                @if($neighbor = $sequence->get($position+$offset))
                    <a href="{{ route('practice.show', [$track->slug,$lesson->slug,$neighbor]) }}">{{ $name }}</a>
                @endif
            @endforeach
        @endif
        <a href="{{ route('lessons.show',[$track->slug,$lesson->slug]) }}#lesson-actions">Review lesson</a>
        @if ($reviewMode)
            <a href="{{ route('groups.practice.next', [$track->slug, $lesson->group->slug, 'mode' => $reviewMode, 'skip' => $variant->id]) }}">Next group question</a>
            <a href="{{ route('groups.review', [$track->slug, $lesson->group->slug]) }}">Back to group review</a>
        @else
            <a href="{{ route('practice.index', [$track->slug, $lesson->slug]) }}">Back to lesson practice</a>
        @endif
    </nav>
</article>
@endsection
