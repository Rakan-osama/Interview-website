<section class="concept-panel guide-overview">
    <div class="lesson-objective">
        <i class="bi bi-bullseye" aria-hidden="true"></i>
        <div><strong>Learning goal</strong>{{ $lesson->objective }}</div>
    </div>
    <h2 id="roadmap">What you’ll learn</h2>
    <p>{{ $guide['intro'] }}</p>
    <nav class="guide-map" aria-label="Learning path">
        @foreach(['principles'=>'Core ideas','case-main'=>count($content['artifacts']).' worked examples','deeper'=>'Beyond the basics','try'=>'Try it yourself','ready'=>'Readiness check'] as $id=>$label)
            <a href="#{{ $id }}"><span class="guide-number">{{ $loop->iteration }}</span>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="mt-3 small"><strong>Before you start</strong> {{ $guide['prerequisite'] }}
        @if(!empty($guide['previous']))
            <a href="{{ route('lessons.show',[$track->slug,$guide['previous'][0]]) }}">{{ $guide['previous'][1] }}</a>
        @endif
    </div>
    <details class="mt-3 guide-syllabus">
        <summary>Full topic map · {{ $track->title }} ({{ $navigation->count() }} lessons)</summary>
        <p class="small muted mt-2">This lesson covers one part of the track. Explore the other topics here, including lessons you’ve already completed.</p>
        <ol>
            @foreach($navigation as $topic)
                <li>
                    @if($topic->slug === $lesson->slug)
                        <strong aria-current="page">{{ $topic->title }} · Here</strong>
                    @else
                        <a href="{{ route('lessons.show',[$track->slug,$topic->slug]) }}">{{ $topic->title }}</a>
                    @endif
                    @if($topic->finished)<i class="bi bi-check-circle" aria-label="Completed"></i>@endif
                </li>
            @endforeach
        </ol>
    </details>
</section>
<section class="concept-panel">
    <h2 id="principles">Core ideas</h2>
    <p>{{ $content['definition'] }}</p>
    <ol class="guide-steps">
        @foreach($guide['points'] as $point)<li>{{ $point }}</li>@endforeach
    </ol>
    @foreach($content['sections'] ?? [] as $section)
        <h3 id="section-{{ $loop->index }}">{{ $section['title'] }}</h3>
        @foreach($section['paragraphs'] ?? [] as $p)<p>{{ $p }}</p>@endforeach
        @if(!empty($section['bullets']))<ul>@foreach($section['bullets'] as $bullet)<li>{{ $bullet }}</li>@endforeach</ul>@endif
    @endforeach
    @if(isset($guide['flow']))
        <ol class="finance-flow" aria-label="Transaction flow">
            @foreach($guide['flow'] as $step)<li>{{ $step }}</li>@endforeach
        </ol>
    @endif
    @if(isset($guide['table']))
        <x-learning.results :columns="$guide['table'][0]" :rows="$guide['table'][1]" :caption="$guide['table'][2]" />
    @endif
</section>
@foreach($content['artifacts'] as $example)
    <section class="concept-panel guide-case" id="case-{{ $example['id'] }}">
        <div class="guide-kicker">Example {{ $loop->iteration }} of {{ $loop->count }} · {{ $example['run']==='guided' ? 'Guided' : 'Interactive' }}</div>
        <h2>{{ $example['label'] }}</h2>
        @if(!isset($example['contextFrom']))<p>{{ $example['purpose'] }}</p>@endif
        @include('learning.example')
        <details open class="walkthrough"><summary>Step by step</summary>
        <ol class="guide-steps">
            @foreach($example['walkthrough'] as $step)<li>{{ $step }}</li>@endforeach
        </ol>
        </details>
        @if(!empty($example['trap']))
            <x-learning.callout kind="warning" title="Watch out">{{ $example['trap'] }}</x-learning.callout>
        @endif
    </section>
@endforeach
<section class="concept-panel">
    <h2 id="deeper">Beyond the basics</h2>
    @foreach($guide['advanced'] as $heading=>$detail)
        <h3>{{ $heading }}</h3><p>{{ $detail }}</p>
    @endforeach
    @include('lesson-context')
    <h3>Explore next</h3>
    <ul>@foreach($guide['related'] as [$slug,$title,$why])
        <li><a href="{{ route('lessons.show',[$track->slug,$slug]) }}">{{ $title }}</a>@if($why) · {{ $why }}@endif</li>
    @endforeach</ul>
</section>
@if($track->slug === \App\Services\FintechCurriculum::SLUG && isset(\App\Services\FintechLab::CASES[$lesson->position]))
    @include('fintech.lab', ['lab'=>\App\Services\FintechLab::CASES[$lesson->position]])
@endif
@include('learning.checks')
<section class="concept-panel">
    <h2 id="ready">Ready for practice?</h2>
    <p class="muted">Check what you can explain without looking back. These checks are optional and reset on reload.</p>
    @foreach($guide['ready'] as $item)
        <label class="guide-tick"><input type="checkbox" class="form-check-input">{{ $item }}</label>
    @endforeach
    <a href="#practice" class="btn btn-primary mt-3">Go to Practice <i class="bi bi-arrow-right"></i></a>
</section>
