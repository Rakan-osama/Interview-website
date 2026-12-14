@extends('layouts.workspace')
@section('title', $variant->displayTitle())
@section('trail')<a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a> / @endsection
@section('page')
<article class="reader">
    @if(session('round.current') === $variant->id && session('round.deadline'))
        <p>Round ends at {{ gmdate('H:i:s', session('round.deadline')) }} UTC</p>
    @endif
    <x-card class="mb-3">
        <p class="small text-body-secondary">{{ $variant->question->type->label() }}</p>
        <p class="preserve">{{ $variant->prompt }}</p>
        @include('practice.material')
        @if ($variant->isWithdrawn() && !$attempt)
            <p class="mb-0">This question has been withdrawn from practice.</p>
        @endif
        @if ($variant->question->type->isChoice())
            @if (!$variant->isWithdrawn() || $attempt)
                @include('practice.choice')
            @endif
        @else
            @unless ($variant->isWithdrawn())
                @include('practice.written-draft')
            @endunless
            <details>
                <summary>Show Professional Answer</summary>
                @include('practice.reference')
                @include('practice.alternate-feedback')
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
    @endif
    <nav class="d-flex flex-wrap gap-3" aria-label="Practice navigation">
        @if ($reviewMode)
            <a href="{{ route('groups.practice.next', [$track->slug, $lesson->group->slug, 'mode' => $reviewMode, 'skip' => $variant->id]) }}">Next group question</a>
            <a href="{{ route('groups.review', [$track->slug, $lesson->group->slug]) }}">Back to group review</a>
        @else
            <a href="{{ route('practice.index', [$track->slug, $lesson->slug]) }}">Back to lesson practice</a>
        @endif
    </nav>
</article>
@endsection
