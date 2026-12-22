@extends('layouts.workspace')
@section('title', $track->title)
@section('trail')<a href="/tracks">Learning Tracks</a> / @endsection
@section('page')
@php
    $live = $track->groups->flatMap->lessons->keyBy('position');
    $complete = $live->filter(fn ($lesson) => $lesson->progress->first()?->completed_at);
    $next = $live->diffKeys($complete)->first();
    $total = count($plan['topics']);
    $core = \App\Services\FintechCurriculum::CORE_COUNT;
    $coreDone = $complete->filter(fn ($lesson) => $lesson->position <= $core)->count();
@endphp
<section class="finance-intro mb-3">
    <div class="d-flex gap-2 align-items-center mb-2">@include('fintech.mark') <strong>Egypt · Payments, banking and financial systems</strong></div>
    <p>{{ $track->description }}</p>
    <p>{{ $complete->count() }} completed · {{ $live->count() }} published · {{ $total }} planned lessons</p>
    <p class="mb-1">Core · {{ $coreDone }} / {{ $core }} &nbsp; Optional · {{ $complete->count()-$coreDone }} / {{ $total-$core }}</p>
    <x-progress label="Core fintech roadmap" :percent="100*$coreDone/$core" />
    <div class="d-flex flex-wrap gap-2 mt-3">
        @if($next)
            <a class="btn btn-primary" href="{{ route('lessons.show',[$track->slug,$next->slug]) }}">Study lesson {{ $next->position }} · {{ $next->title }}</a>
        @endif
        @if($live->isNotEmpty())
            <a class="btn btn-outline-secondary" href="{{ route('interview',['fintech'=>1]) }}">Fintech interview practice</a>
        @endif
    </div>
</section>
<nav class="category-index" aria-label="Fintech levels">
    @foreach(collect($plan['modules'])->groupBy('level') as $level=>$modules)
        <a href="#level-{{ Str::slug($level) }}">{{ $level }} <span>{{ $modules->last()['last']-$modules->first()['first']+1 }}</span></a>
    @endforeach
</nav>
<p class="muted">Choose any published topic. Prerequisites are suggestions. Specialized modules are optional. This roadmap uses simulated transactions and does not change your engineering milestones.</p>
@foreach($plan['modules'] as $module)
    @php
        $id = $module['id'];
        $range = range($module['first'],$module['last']);
        $done = $complete->only($range)->count();
        $count = $live->only($range)->count();
    @endphp
    @if($loop->first || $plan['modules'][$id-2]['level'] !== $module['level'])
        <h2 class="mt-4" id="level-{{ Str::slug($module['level']) }}">{{ $module['level'] }}</h2>
    @endif
    <details class="card finance-module mb-2" id="module-{{ $id }}" @if(in_array($next?->position,$range)) open @endif>
        <summary class="p-3">
            <strong>{{ $id }} · {{ $module['title'] }}</strong>
            <span class="muted">{{ $done }} / {{ count($range) }} completed · {{ $count }} available</span>
            <x-progress class="mt-2" :label="$module['title']" :percent="100*$done/count($range)" />
        </summary>
        <div class="px-3 pb-3">
            @if($module['dependsOn'])
                <p class="small">Suggested preparation
                    @foreach($module['dependsOn'] as $dep)
                        <a href="#module-{{ $dep }}">Module {{ $dep }}</a>
                    @endforeach
                </p>
            @endif
            <ol start="{{ $module['first'] }}" class="mb-0">
                @foreach($range as $number)
                    <li class="py-2 border-top">
                        @if($lesson=$live->get($number))
                            <a href="{{ route('lessons.show',[$track->slug,$lesson->slug]) }}">{{ $lesson->title }}</a>
                            @if($complete->has($number)) <span class="signal tone-success">Completed</span> @endif
                            <a class="ms-2 small" href="{{ route('lessons.show',[$track->slug,$lesson->slug]) }}#practice">Practice</a>
                        @else
                            <span class="muted">{{ $plan['topics'][$number]['title'] }} · Planned</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </details>
@endforeach
@endsection
