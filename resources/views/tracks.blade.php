@extends('layouts.workspace')
@section('title', 'Learning Tracks')
@section('page')
<form class="filter-strip catalog-filters mb-4">
    <div><x-input name="q" label="Find a track or lesson" type="search" :value="$search" maxlength="100" placeholder="Search by title" /></div>
    @foreach ([
        'domain' => ['Domain', [''=>'All domains'] + $domains->all()],
        'level' => ['Difficulty', [''=>'All levels','Junior'=>'Junior','Mid-Level'=>'Mid-Level','Senior'=>'Senior']],
        'completion' => ['Track progress', [''=>'All tracks','new'=>'Not started','started'=>'In progress','finished'=>'Completed']],
        'status' => ['Lesson status', [''=>'All lessons','visited'=>'Visited','unvisited'=>'Unvisited','completed'=>'Completed']],
        'sort' => ['Sort by', ['curriculum'=>'Curriculum','title'=>'Title A–Z','progress'=>'Most complete']],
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
<p class="muted">{{ $tracks->total() }} {{ Str::plural('track',$tracks->total()) }} · Page {{ $tracks->currentPage() }} of {{ $tracks->lastPage() }}</p>
<div class="catalog-grid mb-4">
    @forelse ($tracks as $row)
        <x-track-card :row="$row" />
    @empty
        <x-empty icon="search" title="No matching tracks or lessons"><a href="{{ route('tracks') }}">Clear search</a></x-empty>
    @endforelse
</div>
{{ $tracks->onEachSide(1)->links() }}
@if ($search !== '' || $status || $level)
    <x-card class="mt-3">
        <h2>Matching lessons in these tracks</h2>
        @foreach($tracks as $row)
            @foreach($row['matches'] as $lesson)
                <a class="d-block border-top py-2" href="{{ route('lessons.show',[$lesson->track,$lesson->slug]) }}">{{ $lesson->title }}</a>
            @endforeach
        @endforeach
    </x-card>
@endif
@endsection
