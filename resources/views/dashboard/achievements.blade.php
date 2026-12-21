@php
    $lastWeek = array_slice($days,-7);
    $previous = array_slice($days,-14,7);
@endphp
<x-card class="mb-3">
    <h2><i class="bi bi-calendar2-week me-2"></i>Weekly review</h2>
    <table class="table small">
        <thead><tr><th>Activity</th><th>Last 7 days</th><th>Prior 7 days</th></tr></thead>
        <tbody>
            @foreach(['lessons'=>'Completed lessons','quizzes'=>'Graded attempts'] as $key=>$name)
                <tr><th>{{ $name }}</th><td>{{ array_sum(array_column($lastWeek,$key)) }}</td><td>{{ array_sum(array_column($previous,$key)) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <h3>Achievements</h3>
    <div class="d-flex flex-wrap gap-2 mb-2">
        @if($user->daily_goal && last($days)['lessons'] >= $user->daily_goal)
            <span class="signal tone-success"><i class="bi bi-bullseye"></i> Daily goal met</span>
        @endif
        @if($longest >= 3)
            <span class="signal tone-progress"><i class="bi bi-fire"></i> {{ $longest }} days in a row</span>
        @endif
        @foreach($coverage['milestones'] as $level=>$milestone)
            @if($milestone['reached'])
                <span class="signal tone-award"><i class="bi bi-trophy"></i> {{ $level }} complete</span>
            @endif
        @endforeach
        @foreach($finished as $track)
            <a class="signal tone-success" href="{{ route('tracks.show',$track['slug']) }}">
                <i class="bi bi-check-circle"></i> {{ $track['title'] }} complete
            </a>
        @endforeach
        @foreach($mastered as $topic)
            <span class="signal tone-award"><i class="bi bi-award"></i> {{ $topic->title }} mastery</span>
        @endforeach
    </div>
    <p class="muted mb-0">Complete a track to earn its badge. Mastery also requires at least 80% accuracy across all graded attempts on five or more distinct questions in the track.</p>
</x-card>
