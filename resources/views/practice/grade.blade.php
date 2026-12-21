<details class="sheet-feedback {{ $attempt->is_correct ? 'tone-success' : 'tone-review' }}" @if(empty($collapsed)) open @endif>
    <summary>{{ $attempt->is_correct ? 'Correct' : 'Incorrect' }} · Review answer</summary>
    @foreach($options as $option)
        @php($selected=$attempt->selectedOptions->contains($option))
        <div class="mt-2 p-2 rounded {{ $option->is_correct?'bg-success-subtle text-success-emphasis':($selected?'bg-danger-subtle text-danger-emphasis':'') }}">
            @if($option->is_correct)<strong>✓ Correct answer</strong>@endif
            @if($selected)<strong> · Your selection</strong>@endif
            <div>{{ $option->text }}</div>
            <small>{{ $option->rationale }}</small>
        </div>
    @endforeach
    @include('practice.reference',['referenceAnswer'=>$variant->referenceAnswer(),'artifact'=>$variant->artifact()])
</details>
