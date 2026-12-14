@extends('layouts.workspace')
@section('title', $variant->displayTitle())
@section('trail')<a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a> / @endsection
@section('page')
<article class="reader">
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
                @if (isset($referenceAnswer['code']) || in_array($artifact['language'] ?? '', ['php', 'sql'], true))
                    <label for="practice-answer" class="form-label mt-3">Your code (optional, unsaved)</label>
                    <div class="mb-3"><x-code-editor id="practice-answer" :language="$artifact['language'] ?? 'php'" label="Your code (optional, unsaved)" /></div>
                @else
                    <label for="practice-answer" class="form-label">Your answer (optional, unsaved)</label>
                    <textarea id="practice-answer" class="form-control mb-3" rows="5"></textarea>
                @endif
            @endunless
            <details>
                <summary>Show Professional Answer</summary>
                @include('practice.reference')
                @include('practice.alternate-feedback')
            </details>
        @endif
    </x-card>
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
