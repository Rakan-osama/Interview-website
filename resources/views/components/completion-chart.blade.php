@props(['days'])
@php
    $total = array_sum(array_column($days,'lessons'));
    $running = 0;
    $points = [];
    foreach ($days as $date => $counts) {
        $running += $counts['lessons'];
        $points[$date] = [count($points)*300/(count($days)-1), 55-50*$running/max(1,$total), $running];
    }
@endphp
@if($total)
    <svg viewBox="-4 0 308 60" class="trend" role="img" aria-label="{{ $total }} cumulative completions in the selected period">
        <polyline points="{{ collect($points)->map(fn ($p) => $p[0].','.$p[1])->join(' ') }}" fill="none" stroke="currentColor" stroke-width="2"/>
        @foreach($points as $date=>[$x,$y,$n])
            <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $loop->last ? 2.5 : 1 }}" fill="currentColor"><title>{{ $date }} · {{ $n }} total</title></circle>
        @endforeach
    </svg>
    <small>{{ $total }} {{ Str::plural('completion',$total) }} since {{ array_key_first($days) }}</small>
@else
    <p class="muted">No completed lessons in this period.</p>
@endif
