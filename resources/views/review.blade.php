@extends('layouts.workspace')
@section('title', 'Group review')
@section('trail')<a href="{{ route('tracks.show', $track->slug) }}">{{ $track->title }}</a> / @endsection
@section('page')
<h2 class="mb-3">{{ $group->title }}</h2>
@if (session('review_status'))
    <x-alert type="info">{{ session('review_status') }}</x-alert>
@endif
<div class="d-flex flex-wrap gap-3 mb-3">
    <a class="btn btn-primary" href="{{ route('groups.practice.next', [$track->slug, $group->slug]) }}">Start group practice</a>
    <a class="btn btn-outline-secondary" href="{{ route('groups.practice.next', [$track->slug, $group->slug, 'mode' => 'incorrect']) }}">Review incorrect choices</a>
</div>
@foreach ($lessons as $lesson)
    <x-card class="mb-3">
        <h3><a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a></h3>
        @if($track->slug === \App\Services\FintechCurriculum::SLUG)
            <a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}#practice">Attempt questions</a>
        @else
        <p>{{ $lesson->article['interview_question'] }}</p>
        <details><summary>Show reference answer</summary><p class="mt-2">{{ $lesson->article['model_answer'] }}</p></details>
        @endif
    </x-card>
@endforeach
@endsection
