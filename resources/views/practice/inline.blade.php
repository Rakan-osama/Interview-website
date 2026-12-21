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
    @if($track->slug === \App\Services\FintechCurriculum::SLUG)
        <label class="mb-3">Question difficulty
            <select class="form-select" data-difficulty>
                <option value="">All levels</option><option>Junior</option><option>Mid-Level</option><option>Senior</option>
            </select>
        </label>
    @endif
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
        data-level="{{ $variant?->question->difficulty }}" data-id="{{ $id }}" data-state="{{ $state }}" data-draft="{{ filled($body) && $body!==$submitted ? 1 : 0 }}" data-respond="{{ $respond }}">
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
        @include('practice.response')
    </section>
@endforeach
