<form action="{{ $kind==='MCQ' ? route('practice.attempt',[$track->slug,$lesson->slug,$id]) : $respond }}" method="post">
    @csrf
    @if($kind==='MCQ')
        @php($single=$variant->question->type === \App\Enums\QuestionType::SingleChoice)
        <input type="hidden" name="submission_id" value="{{ Str::uuid() }}">
        <fieldset @disabled($attempt!==null)>
            <legend class="small muted">{{ $single?'Choose one answer':'Choose all correct answers' }}</legend>
            @foreach($variant->options->shuffle() as $option)
                <label class="guide-tick">
                    <input class="form-check-input" type="{{ $single?'radio':'checkbox' }}" name="options[]" value="{{ $option->id }}" @checked($attempt?->selectedOptions->contains($option))>
                    <span>{{ $option->text }}</span>
                </label>
            @endforeach
        </fieldset>
    @elseif($kind==='Coding')
        <strong>Your code</strong>
        @if($card['runnable'])
            <x-learning.runner language="php" :code="$body ?? $starter" label="Your code" expected="" />
        @else
            <x-code-editor :language="$language" :code="$body ?? $starter" label="Your code" :editable="true" />
            <p class="muted small">Guided exercise · Compare your solution after submitting.</p>
        @endif
        @if($card['explain'])
            <label class="form-label mt-3" for="explanation-{{ $id }}">Your explanation</label>
            <textarea class="form-control" id="explanation-{{ $id }}" name="explanation" rows="4" maxlength="20000" placeholder="Explain the decisions and edge cases requested above.">{{ "\n".($explanation ?? '') }}</textarea>
        @endif
    @else
        <label for="response-{{ $id }}" class="form-label">{{ !$variant && filled($body) && !$submitted ? 'Saved lesson draft' : 'Your answer' }}</label>
        <textarea class="form-control" id="response-{{ $id }}" name="written_draft" rows="5" maxlength="20000" placeholder="Explain your reasoning and include an example.">{{ "\n".($body ?? '') }}</textarea>
    @endif
    <div class="d-flex gap-2 flex-wrap mt-3">
        @if($kind!=='MCQ')
            <button class="btn btn-outline-secondary" type="submit" value="draft">Save Draft</button>
        @endif
        <button class="btn btn-primary" type="submit" value="submit" @if($attempt) hidden @endif>{{ $kind==='MCQ'?'Check Answer':'Submit Answer' }}</button>
        <button type="button" class="btn btn-outline-secondary" data-retry @if(!$attempt && $submitted===null) hidden @endif>Try Again</button>
    </div>
    <div class="small mt-2" role="status" data-message>{{ session('practice_status') }}</div>
</form>
<div data-feedback>
    @if($attempt)
        @include('practice.grade',['options'=>$variant->options,'collapsed'=>true])
    @elseif($submitted!==null)
        @include('practice.solution')
    @endif
</div>
