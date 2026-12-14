@foreach ($alternateFeedback as $alternate)
    <details class="mb-3">
        <summary>Alternate explanation</summary>
        @include('practice.reference', ['variant' => $alternate, 'referenceAnswer' => $alternate->referenceAnswer()])
    </details>
@endforeach
