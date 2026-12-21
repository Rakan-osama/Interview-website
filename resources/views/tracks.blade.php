@extends('layouts.workspace')
@section('title', 'Learning Tracks')
@section('page')
<form id="catalog" class="filter-strip catalog-filters mb-4">
    <div><x-input name="q" label="Find a track or lesson" type="search" :value="$search" maxlength="100" placeholder="Search by title" /></div>
    @foreach ([
        'domain' => ['Domain', [''=>'All domains'] + $domains->all()],
        'level' => ['Difficulty', [''=>'All levels','Junior'=>'Junior','Mid-Level'=>'Mid-Level','Senior'=>'Senior','Specialized'=>'Specialized']],
        'completion' => ['Track progress', [''=>'All tracks','new'=>'Not started','started'=>'In progress','finished'=>'Completed']],
        'status' => ['Lesson status', [''=>'All lessons','visited'=>'Visited','unvisited'=>'Unvisited','completed'=>'Completed']],
        'sort' => ['Sort within category', ['curriculum'=>'Curriculum','title'=>'Title A–Z','progress'=>'Most complete','difficulty'=>'Difficulty']],
    ] as $field => [$label,$options])
        <div>
            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
            <select class="form-select" name="{{ $field }}" id="{{ $field }}">
                @foreach ($options as $key => $text)<option value="{{ $key }}" @selected($$field === $key)>{{ $text }}</option>@endforeach
            </select>
        </div>
    @endforeach
    <div class="d-flex gap-2"><x-button>Search</x-button><a class="btn btn-outline-secondary" href="{{ route('tracks') }}">Clear</a></div>
</form>
@php($count = $categories->sum(fn ($group) => $group->count()))
@if ($categories->isEmpty())
    <x-empty icon="search" title="No matching tracks or lessons"><a href="{{ route('tracks') }}">Clear search</a></x-empty>
@else
    <div class="catalog-summary">
        <strong>{{ $count }} {{ Str::plural('track', $count) }}</strong>
        <span>{{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}</span>
    </div>
    @if($categories->count() > 1)
        <nav aria-label="Jump to category" class="category-index">
            @foreach($categories as $key => $group)
                <a href="#category-{{ $key }}">{{ $domains[$key] }} <span>{{ $group->count() }}</span></a>
            @endforeach
        </nav>
    @endif
    @foreach($categories as $key => $group)
        <section class="track-category" style="--category:var(--{{ ['indigo','emerald','sky','violet','amber','rose','cyan','midnight','lavender'][$domains->keys()->search($key)%9] }})" id="category-{{ $key }}" aria-labelledby="heading-{{ $key }}">
            <header>
                <h2 id="heading-{{ $key }}">{{ $domains[$key] }}</h2>
                <x-badge>{{ $group->count() }} {{ Str::plural('track',$group->count()) }}</x-badge>
                <a href="#catalog" class="ms-auto">Back to top <i class="bi bi-arrow-up" aria-hidden="true"></i></a>
            </header>
            <div class="catalog-grid">
                @foreach($group as $row)
                    <x-track-card :row="$row" :score="$scores->get($row['track']->track)" />
                @endforeach
            </div>
            @if ($search !== '' || $status || $level)
                <x-card class="mt-3">
                    <h3>Matching lessons</h3>
                    @foreach($group as $row)
                        @foreach($row['matches'] as $lesson)
                            <a class="d-block border-top py-2" href="{{ route('lessons.show',[$lesson->track,$lesson->slug]) }}">{{ $lesson->title }}</a>
                        @endforeach
                    @endforeach
                </x-card>
            @endif
        </section>
    @endforeach
@endif
@endsection
