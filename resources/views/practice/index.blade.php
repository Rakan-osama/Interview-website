@extends('layouts.workspace')
@section('title', 'Lesson practice')
@section('trail')<a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}">{{ $lesson->title }}</a> / @endsection
@section('page')
<x-card>
    <ul class="list-unstyled mb-0">
        @forelse ($questions as $question)
            <li class="py-2">
                <a href="{{ route('practice.show', [$track->slug, $lesson->slug, $question->variants->first()]) }}">{{ $question->title }}</a>
                @php($first = $question->variants->first()->setRelation('question', $question))
                <span class="text-body-secondary small">{{ \App\Support\PracticePresentation::card($track, $lesson, $first)['type'] }}</span>
                @foreach ($question->variants->skip(1) as $variant)
                    <a class="ms-2 small" href="{{ route('practice.show', [$track->slug, $lesson->slug, $variant]) }}">{{ data_get($variant->details, 'title', 'Variation '.($loop->iteration + 1)) }}</a>
                @endforeach
            </li>
        @empty
            <li>No additional questions for this lesson. <a href="{{ route('lessons.show', [$track->slug, $lesson->slug]) }}#practice">Open the lesson exercise</a>.</li>
        @endforelse
    </ul>
    {{ $questions->links() }}
</x-card>
@endsection
