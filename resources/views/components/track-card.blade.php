@php
    $track = $row['track'];
    $percent = (int) floor($row['progress'] * 100);
    $review = $row['state'] === 'finished';
    $finance = $track->track === \App\Services\FintechCurriculum::SLUG;
    $overview = route('tracks.show',$track->track);
    $url = $review ? $overview : route('lessons.show',[$track->track,$row['target']->slug]);
@endphp
<article class="tc-card" data-track="{{ $track->track }}">
    <div class="tc-top">
        @include('components.track-icon')
        <span class="tc-level" data-level="{{ Str::before($row['levels'],' · ') }}">{{ $row['levels'] ?: 'Unassigned' }}</span>
    </div>
    <div class="tc-info">
        <h3><a href="{{ $overview }}" title="{{ $finance ? 'Explore roadmap' : 'View modules and lessons' }}">{{ $track->name }}</a></h3>
        <p title="{{ $track->description }}">{{ $track->description }}</p>
        @if($score)<small>Quiz accuracy · {{ round($score->score,1) }}% ({{ $score->attempts }} attempts)</small>@endif
        @if($showMatches && $row['links']->isNotEmpty())
            <div class="tc-hits">
                @foreach($row['links'] as $lesson)
                <a href="{{ route('lessons.show',[$track->track,$lesson->slug]) }}" title="{{ $lesson->module }}"><i class="bi bi-book"></i> {{ $lesson->title }}</a>
                @endforeach
            </div>
        @endif
    </div>
    <div class="tc-bottom">
        @if($review)<span class="tc-done"><i class="bi bi-check-circle-fill"></i> Completed</span>@endif
        <div><span><i class="bi bi-book"></i> {{ $row['completed'] }} / {{ $row['total'] }} {{ $finance ? 'core lessons' : 'lessons' }}</span><span>{{ $percent }}%</span></div>
        <progress max="100" value="{{ $percent }}" aria-label="{{ $track->name }}"></progress>
        <a href="{{ $url }}" class="tc-action">{{ ['new'=>'Start Learning','started'=>'Continue Learning','finished'=>'Review Track'][$row['state']] }}<span class="visually-hidden">{{ $track->name }}</span> <i class="bi bi-arrow-right"></i></a>
        @if($finance)<a class="tc-map" href="{{ $overview }}">Explore roadmap</a>@endif
    </div>
</article>
