@if(($draft !== $submitted || $explanation !== $submittedExplanation) && (filled($draft) || filled($explanation)))
    <h3 class="h6">Saved draft</h3>
    <pre>{{ $draft }}</pre>
    <p class="preserve">{{ $explanation }}</p>
@endif
@if($submitted !== null)
    @include('practice.solution')
@endif
