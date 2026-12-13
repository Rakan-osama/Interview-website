@extends('layouts.workspace')
@section('title', $variant->question->title)
@section('trail')<a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a> / @endsection
@section('page')
<article class="reader">
    <x-card class="mb-3">
        <p class="small text-body-secondary">{{ $variant->question->type->label() }}</p>
        <p class="preserve">{{ $variant->prompt }}</p>
        @if ($variant->question->type->isChoice())
            @include('practice.choice')
        @else
            <label for="practice-answer" class="form-label">Your answer (optional, unsaved)</label>
            <textarea id="practice-answer" class="form-control mb-3" rows="5"></textarea>
            <details>
                <summary>Show Professional Answer</summary>
                <p class="mt-2 preserve">{{ $variant->answer }}</p>
            </details>
        @endif
    </x-card>
    <a href="{{ route('practice.index', [$track->slug, $lesson->slug]) }}">Back to lesson practice</a>
</article>
@endsection
