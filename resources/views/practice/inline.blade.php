<section class="concept-panel sheet-summary">
    <h2>Practice</h2>
    <p data-counts role="status">{{ $cards->count() }} questions</p>
    <progress class="completion" aria-label="Questions answered" max="{{ max(1,$cards->count()) }}" value="0"></progress>
    <div class="d-flex flex-wrap gap-2 my-3">
        @foreach(['All','MCQ','Thinking','Coding'] as $kind)
            @if($kind==='All' || $cards->contains('type',$kind))
                <button type="button" data-filter="{{ $kind }}" class="btn btn-sm btn-outline-secondary" aria-pressed="{{ $kind==='All'?'true':'false' }}">{{ $kind }}</button>
            @endif
        @endforeach
    </div>
    <nav class="d-flex gap-2 flex-wrap" aria-label="Jump to question">
        @foreach($cards as $card)
            <button class="btn btn-sm btn-outline-secondary" type="button" data-jump="{{ $card['id'] }}">{{ $loop->iteration }}</button>
        @endforeach
    </nav>
</section>
@foreach($cards as $card)
    @php
        ['variant'=>$variant,'artifact'=>$artifact,'type'=>$kind,'id'=>$id,'starter'=>$starter] = $card;
        $attempt = $attempts->get($id);
        $draft = $variant ? $drafts->get($id) : $lessonDraft;
        $submitted = $draft?->submitted_answer;
        $body = $variant ? $draft?->body : $draft?->answer;
        $state = $attempt ? ($attempt->is_correct ? 'Correct' : 'Needs review') : ($submitted!==null?'Answered':'Unanswered');
        $respond = route('practice.respond',[$track->slug,$lesson->slug,$variant?->id]);
        $language = $artifact['language'] ?? 'php';
        $presentation = $card;
    @endphp
    <section id="question-{{ $id }}" tabindex="-1" class="concept-panel sheet-question" data-kind="{{ $kind }}"
        data-id="{{ $id }}" data-state="{{ $state }}" data-draft="{{ filled($body) && $body!==$submitted ? 1 : 0 }}" data-respond="{{ $respond }}">
        <div class="d-flex flex-wrap align-items-center gap-2 small">
            <x-badge>{{ $kind }}</x-badge>
            <span class="muted">{{ $variant?->question->difficulty ?? $lesson->level }}</span>
            <strong data-state-label class="ms-auto">{{ $state }}</strong>
        </div>
        <h2 id="practice-question-{{ $id }}">Question {{ $loop->iteration }}</h2>
        @if($variant)
            @include('practice.material',['attempt'=>null, 'inline'=>true])
        @elseif(isset($lesson->article['learning_content']))
            <p class="muted">{{ $lesson->objective }}</p>
            @php($example = json_decode($lesson->article['learning_content'],true)['artifacts'][0] ?? null)
            @if(!empty($example['content']))
                @if(\App\Support\CodeLanguage::mode($example['language'] ?? null,$example['content']))
                    <x-code-block :language="$example['language'] ?? null" :code="$example['content']" label="Lesson example" />
                @else
                    <p class="preserve">{{ $example['content'] }}</p>
                @endif
            @endif
        @endif
        <p class="preserve fw-semibold">{{ $card['prompt'] }}</p>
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
                @if($language==='php' && !preg_match('/vendor\/autoload|sqlite:|Illuminate\\\\|STDIN|^use App\\\\/m',$starter))
                    <x-learning.runner language="php" :code="$body ?? $starter" label="Your code" expected="" />
                @else
                    <x-code-editor :language="$language" :code="$body ?? $starter" label="Your code" :editable="true" />
                    <p class="muted small">Guided exercise · Compare your solution after submitting.</p>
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
                <button type="button" class="btn btn-outline-secondary" data-retry @if(!$attempt && !$submitted) hidden @endif>Try Again</button>
            </div>
            <div class="small mt-2" role="status" data-message></div>
        </form>
        <div data-feedback>
            @if($attempt)
                @include('practice.grade',['options'=>$variant->options,'collapsed'=>true])
            @elseif($submitted!==null)
                @include('practice.solution',['open'=>false])
            @endif
        </div>
    </section>
@endforeach
