@php
    $source = $example['content'];
    $language = $example['language'];
    $sql = $example['id'] === 'main' ? \App\Support\LessonSql::example($lesson->slug, $source, $example['expectedResult']) : null;
@endphp
@if($sql)
    <details><summary>SQLite input data and schema</summary>
        <x-code-block language="sql" label="Setup" :code="$sql['setup']" />
    </details>
    <x-code-block language="sql" label="SQLite query" :scratch="true" :code="$sql['query']" />
    @if($sql['rows'])
        <x-learning.results :columns="$sql['columns']" :rows="$sql['rows']" caption="Expected rows from the supplied data" />
    @endif
    @if(str_contains($sql['query'],'?'))
        <p>Parameters in order · {{ $lesson->slug === 'choose-an-index-from-a-workload-1' ? '7, 15' : '2025-04-10 00:00:00, 2025-04-11 00:00:00' }}</p>
    @endif
    @if(str_contains($source,'EXPLAIN QUERY PLAN'))
        <x-learning.plan :query="$sql['query']">Compare the access path and sort cost. MariaDB uses EXPLAIN.</x-learning.plan>
    @endif
    <details><summary>PHP integration and raw output</summary>
@endif
@if(isset($example['contextFrom']))
    @php($prior = collect($content['artifacts'])->firstWhere('id',$example['contextFrom']))
    <div class="guide-evidence mb-3">
        <a href="#case-{{ $prior['id'] }}"><i class="bi bi-arrow-up"></i> Revisit the earlier case</a>
        @if($prior['language']==='text')
            <p class="preserve mb-0">{{ $prior['content'] }}</p>
        @else
            <details><summary>Show input</summary>
                <x-code-block :language="$prior['language']" :code="$prior['content']" label="Case input" />
            </details>
        @endif
    </div>
    @if($example['purpose'] !== 'Check the consequence before reading the explanation.')
        <p>{{ $example['purpose'] }}</p>
    @endif
@elseif($example['run'] !== 'guided')
    <x-learning.runner :code="$source" :language="$example['run']" :label="$example['label']" :expected="$example['expectedResult']" />
@elseif(\App\Support\CodeLanguage::mode($language,$source))
    <x-code-block :scratch="true" :language="$language" :label="$example['label']" :code="$source" />
    <p class="small muted">Guided example · Editing changes your local copy. The result below describes the original source.</p>
@else
    <p class="guide-evidence preserve">{{ $source }}</p>
@endif
@if($sql)</details>@endif
<div class="output-panel mb-3"><strong>{{ $language === 'text' ? 'Decision' : 'Expected result' }}</strong>
    <div class="preserve">{{ $example['expectedResult'] }}</div>
</div>
