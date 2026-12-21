@props(['scores'])
@php
    $topics = $scores->sortByDesc('attempts')->take(6)->values();
    $polygon = function ($scale = null) use ($topics) {
        return $topics->map(function ($topic,$index) use ($topics,$scale) {
            $angle = 2*pi()*$index/$topics->count();
            $radius = 0.78*($scale ?? $topic->score);
            return (100+sin($angle)*$radius).','.(100-cos($angle)*$radius);
        })->join(' ');
    };
@endphp
@if($topics->count() >= 3)
    <svg viewBox="0 0 200 200" role="img" class="radar" aria-label="Accuracy by track, numbered clockwise from the top">
        @foreach([25,50,75,100] as $scale)
            <polygon points="{{ $polygon($scale) }}" stroke="var(--field-edge)" fill="none"/>
        @endforeach
        <polygon points="{{ $polygon() }}" stroke="currentColor" stroke-width="3" fill="currentColor" fill-opacity=".25"/>
        @foreach($topics as $i=>$topic)
            @php($angle = 2*pi()*$i/$topics->count())
            <text x="{{ 100+sin($angle)*91 }}" y="{{ 104-cos($angle)*91 }}" fill="var(--ink)" font-size="12" text-anchor="middle">{{ $i+1 }}<title>{{ $topic->title }} · {{ round($topic->score) }}%</title></text>
        @endforeach
    </svg>
@endif
<ol class="small">
    @foreach($topics as $topic)
        <li>{{ $topic->title }} · {{ $topic->correct }}/{{ $topic->attempts }}</li>
    @endforeach
</ol>
