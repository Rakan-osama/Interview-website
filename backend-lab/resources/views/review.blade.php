@extends('layouts.workspace')
@section('title', 'Group review')
@section('trail')<a href="{{ route('tracks.show', $track->slug) }}">{{ $track->title }}</a> / @endsection
@section('page')
<h2 class="mb-3">{{ $group->title }}</h2>
@foreach ($lessons as $lesson)
    <x-card class="mb-3">
        <h3><a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a></h3>
        <p>{{ $lesson->article['interview_question'] }}</p>
        <details><summary>Show reference answer</summary><p class="mt-2">{{ $lesson->article['model_answer'] }}</p></details>
    </x-card>
@endforeach
@endsection
