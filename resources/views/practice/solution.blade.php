<details class="sheet-feedback" @if($open) open @endif>
    <summary>Professional answer</summary>
    <p class="muted small mt-2">Self-assessment · Compare your submission with the explanation below.</p>
    <details><summary>Your submitted answer</summary>
        @if($card['type']==='Coding')
            <x-code-block :code="$submitted" label="Your submission" :language="$card['artifact']['language'] ?? 'php'" />
        @else
            <p class="preserve">{{ $submitted }}</p>
        @endif
    </details>
    @if($card['variant'])
        @php($ref=\App\Support\PracticePresentation::for($lesson,$card['variant'],$card['artifact'],$track->slug))
        @include('practice.reference',['variant'=>$card['variant'],'artifact'=>$card['artifact'],'referenceAnswer'=>$ref['reference']])
        @if(!$card['generic'])
            @include('practice.alternate-feedback',['alternateFeedback'=>$card['variant']->alternateFeedback(),'artifact'=>$card['artifact']])
        @endif
    @else
        <p class="preserve">{{ $lesson->article['model_answer'] }}</p>
        @if(!empty($lesson->article['common_mistake']))<strong>Common mistake</strong><p>{{ $lesson->article['common_mistake'] }}</p>@endif
    @endif
</details>
