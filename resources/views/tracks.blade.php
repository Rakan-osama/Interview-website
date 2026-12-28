@extends('layouts.workspace')
@section('title', 'Learning Tracks')
@push('editor')
{{-- Keep the catalog self-contained on reload. Filtering replaces only #track-browser. --}}
@unless(request()->ajax())
@php
    $icons = public_path('assets/vendor/bootstrap-icons@1.13.1/font');
    $font = base64_encode(file_get_contents($icons.'/fonts/bootstrap-icons.woff2'));
    $iconCss = file_get_contents($icons.'/bootstrap-icons.min.css');
@endphp
<style id="track-styles">
{!! preg_replace('/src:url\("fonts\/bootstrap-icons\.woff2[^}]+/', 'src:url(data:font/woff2;base64,'.$font.') format("woff2")', $iconCss) !!}
{!! file_get_contents(public_path('assets/css/brand.css')) !!}
{!! file_get_contents(public_path('assets/css/tracks.css')) !!}
</style>
@endunless
@endpush
@push('scripts')
<script defer src="/assets/js/tracks.js?v={{ filemtime(public_path('assets/js/tracks.js')) }}"></script>
@endpush
@section('page')
@php
    $labels = [
        'foundations-problem-solving'=>'Foundations', 'programming-construction'=>'Programming',
        'data-databases'=>'Databases', 'feature-design-architecture'=>'Architecture',
        'distributed-scalability'=>'Distributed Systems', 'security-privacy'=>'Security',
        'testing-delivery'=>'Testing', 'production-operations'=>'Operations',
        'professional-practice'=>'Professional Practice', 'financial-engineering'=>'FinTech',
    ];
    $fields = [
        'domain'=>['Domain', [''=>'All domains'] + $domains->all()],
        'level'=>['Difficulty', [''=>'All difficulties','Junior'=>'Junior','Mid-Level'=>'Mid-Level','Senior'=>'Senior','Specialized'=>'Specialized']],
        'completion'=>['Track progress', [''=>'Any progress','new'=>'Not started','started'=>'In progress','finished'=>'Completed']],
        'status'=>['Lesson status', [''=>'All lesson statuses','visited'=>'Visited','unvisited'=>'Unvisited','completed'=>'Completed']],
    ];
    $active = array_filter(compact('domain','level','completion','status'), 'strlen');
    $args = $active + ['q'=>$search,'sort'=>$sort === 'curriculum' ? '' : $sort];
    $link = fn($patch) => route('tracks',array_filter(array_replace($args,$patch),'strlen'));
    $count = $categories->sum(fn($group) => $group->count());
@endphp
<div id="track-browser">
    @if($continuing->isNotEmpty())
    <section class="tc-resume" aria-label="Continue learning">
        <h2>Continue learning <i class="bi bi-chevron-right"></i></h2>
        @foreach($continuing as $item)
            @php($track = $item['track'])
            @php($pct = (int) floor($item['progress'] * 100))
            <a data-topic="{{ $track->domain_key }}" href="{{ route('lessons.show',[$track->track,$item['target']->slug]) }}" title="Resume {{ $track->name }} · {{ $item['target']->title }}">
                @include('components.track-icon')
                <span><strong>{{ $track->name }}</strong><small>Lesson {{ $item['number'] }} · {{ $item['target']->title }}</small></span>
                <span class="tc-stat">{{ $pct }}%<progress max="100" value="{{ $pct }}" aria-label="{{ $track->name }}"></progress></span>
            </a>
        @endforeach
    </section>
    @endif
    <header class="tc-heading">
        <h1 class="mb-3">Learning Tracks</h1>
        <span role="status">{{ $count }} {{ Str::plural('track',$count) }} · {{ $categories->count() }} {{ Str::plural('category',$categories->count()) }}</span>
    </header>
    <form class="tc-bar" action="{{ route('tracks') }}" method="get">
        <label class="tc-search"><i class="bi bi-search"></i><input type="search" name="q" maxlength="100" value="{{ $search }}" placeholder="Search tracks or lessons..." aria-label="Search tracks or lessons"></label>
        <button type="button" class="tc-filter" aria-haspopup="dialog" aria-controls="track-filters"><i class="bi bi-funnel"></i> Filters @if($active)<b>{{ count($active) }}</b>@endif</button>
        <select name="sort" aria-label="Sort within category" title="Sort within each category">
            @foreach(['curriculum'=>'Curriculum','recent'=>'Recently studied','progress'=>'Progress','difficulty'=>'Difficulty','title'=>'Title A–Z'] as $value=>$text)
            <option value="{{ $value }}" @selected($value===$sort)>Sort: {{ $text }}</option>
            @endforeach
        </select>
        <div class="tc-views" role="group" aria-label="Layout">
            @foreach(['grid'=>'grid','list'=>'list-ul'] as $mode=>$icon)
            <button type="button" value="{{ $mode }}" aria-label="{{ ucfirst($mode) }} view" title="{{ ucfirst($mode) }} view" aria-pressed="{{ $mode==='grid'?'true':'false' }}"><i class="bi bi-{{ $icon }}"></i></button>
            @endforeach
        </div>
        <dialog id="track-filters" aria-labelledby="filter-title">
            <header><h2 id="filter-title"><i class="bi bi-funnel"></i> Filters</h2><button type="button" aria-label="Close filters" data-close><i class="bi bi-x-lg"></i></button></header>
            @foreach($fields as $field=>[$label,$choices])
                <label>{{ $label }}
                    <select name="{{ $field }}">@foreach($choices as $value=>$text)<option value="{{ $value }}" @selected($$field === $value)>{{ $text }}</option>@endforeach</select>
                </label>
            @endforeach
            <footer><a data-load href="{{ $link(array_fill_keys(array_keys($fields),'')) }}">Reset filters</a><button>Apply filters</button></footer>
        </dialog>
    </form>
    @if($active || $search !== '')
    <div class="tc-chips">
        @foreach($active + ($search !== '' ? ['q'=>$search] : []) as $field=>$value)
            <a data-load href="{{ $link([$field=>'']) }}" title="Remove {{ $fields[$field][0] ?? 'search' }}">{{ $fields[$field][1][$value] ?? $value }} <i class="bi bi-x-lg"></i></a>
        @endforeach
        <a data-load href="{{ route('tracks') }}">Clear all</a>
    </div>
    @endif
    <div class="tc-strip">
        <nav aria-label="Categories">
            @foreach([''=>'All tracks']+$domains->all() as $key=>$title)
                @php($size = $key === '' ? $counts->sum() : $counts[$key])
                <a data-load href="{{ $link(['domain'=>$key]) }}" @if($domain===$key)aria-current="true"@endif title="{{ $title }}">
                    <strong>{{ $labels[$key] ?? $title }}</strong><small>{{ $size }} {{ Str::plural('track',$size) }}</small>
                </a>
            @endforeach
        </nav>
        <button type="button" title="More categories" aria-label="More categories"><i class="bi bi-chevron-right"></i></button>
    </div>
    <div class="tc-results">
        @forelse($categories as $key=>$group)
        <details open data-topic="{{ $key }}" id="category-{{ $key }}">
            <summary><h2>{{ $domains[$key] }}</h2><span>{{ $group->count() }} {{ Str::plural('track',$group->count()) }}</span><i class="bi bi-chevron-right"></i></summary>
            <div class="tc-grid">
                @foreach($group as $row)
                    @include('components.track-card', ['score' => $scores->get($row['track']->track), 'showMatches' => $search !== '' || $level || $status])
                @endforeach
            </div>
            <a class="visually-hidden-focusable" href="#category-{{ $key }}">Back to {{ $domains[$key] }}</a>
        </details>
        @empty
            <x-empty icon="search" title="No matching tracks or lessons"><a data-load href="{{ route('tracks') }}">Clear search</a></x-empty>
        @endforelse
    </div>
</div>
@endsection
