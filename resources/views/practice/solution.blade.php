<details class="sheet-feedback">
    <summary>Show Professional Answer</summary>
    <p class="muted small mt-2">Compare your submission with the explanation below.</p>
    <details><summary>Your submitted answer</summary>
        @if($card['type']==='Coding')
            <x-code-block :code="$submitted" label="Your submission" :language="$card['language']" />
            @if(filled($submittedExplanation ?? null))
                <p class="preserve">{{ $submittedExplanation }}</p>
            @endif
        @else
            <p class="preserve">{{ $submitted }}</p>
        @endif
    </details>
    @php($reference = \App\Support\PracticePresentation::solution($track, $lesson, $card['variant']))
    @include('practice.reference', [
        'variant'=>$card['variant'], 'referenceAnswer'=>$reference,
        'artifact'=>['language'=>$card['language']],
    ])
    @if($card['variant'] && !$card['generic'])
        @include('practice.alternate-feedback',['alternateFeedback'=>$card['variant']->alternateFeedback(),'artifact'=>$card['artifact']])
    @endif
</details>
