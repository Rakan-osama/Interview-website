@props(['results'])
@php($graded = ($results['correct'] ?? 0) + ($results['incorrect'] ?? 0))
@if($results->isEmpty())
    <p class="muted">Complete a round question to start recording interview results.</p>
@else
    @if($graded)
        <x-progress label="Correct graded answers" class="my-2" :percent="100*$results->get('correct',0)/$graded" />
    @endif
    <p>Graded accuracy · {{ $graded ? round($results->get('correct',0)*100/$graded,1).'% ('.$results->get('correct',0).' / '.$graded.')' : 'No graded answers' }}</p>
    <p>Self-assessment · {{ $results->get('confident',0) }} confident · {{ $results->get('review',0) }} for review</p>
@endif
