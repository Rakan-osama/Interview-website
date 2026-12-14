@if (isset($referenceAnswer['direct']))
    <p class="mt-2 preserve">{{ $referenceAnswer['direct'] }}</p>
@endif
@if ($referenceAnswer && ($reference = data_get($variant->details, 'reference')))
    <p class="small"><a href="{{ $reference }}" rel="noreferrer">Source reference</a></p>
@endif
@php($shown = array_map('trim', array_intersect_key($referenceAnswer, ['direct' => true])))
@foreach (['reasoning' => 'Reasoning', 'detailed' => 'Explanation', 'commonMistake' => 'Common mistake', 'followUp' => 'Follow-up question', 'guidance' => 'Guidance'] as $key => $heading)
    @if (isset($referenceAnswer[$key]) && !in_array(trim($referenceAnswer[$key]), $shown, true))
        <h3 class="h6 mt-3">{{ $heading }}</h3>
        <p class="preserve">{{ $referenceAnswer[$key] }}</p>
        @php($shown[] = trim($referenceAnswer[$key]))
    @endif
@endforeach
@if (isset($referenceAnswer['code']))
    <div class="mb-3">
        <h3 class="h6 mt-3">Reference code</h3>
        <x-code-editor :language="$artifact['language'] ?? 'php'" label="Reference code" :code="$referenceAnswer['code']" />
        @if (in_array(\App\Support\CodeLanguage::mode($artifact['language'] ?? 'php', $referenceAnswer['code']), ['application/x-httpd-php', 'text/x-php'], true))
            <x-php-local-instructions />
        @endif
    </div>
@endif
