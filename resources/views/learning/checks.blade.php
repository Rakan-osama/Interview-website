<section class="concept-panel">
    <h2 id="try">Try it yourself</h2>
    <p class="muted">Work through these short exercises before Practice. Answers stay on this page and won’t change your scores.</p>
    @foreach($guide['checks'] as $check)
        <div class="quick-check border-top pt-3 mt-3">
            <div class="guide-kicker">Exercise {{ $loop->iteration }} · {{ isset($check['code']) ? 'Edit and run' : (isset($check['options']) || isset($check['exact']) ? 'Quick check' : 'Self-assessment') }}</div>
            @if(!empty($check['context']))<p class="mt-2">{{ $check['context'] }}</p>@endif
            @if(!empty($check['evidence']))
                <x-code-block :language="$check['language']" :code="$check['evidence']" label="Given code" />
            @endif
            <p class="mt-2 fw-semibold" id="task-{{ $loop->index }}">{{ $check['task'] }}</p>
            @if(isset($check['code']))
                <x-learning.runner :code="$check['code']" :language="$check['language'] ?? 'php'" :label="$check['task']" :expected="$check['expected']" />
                <strong>Target output</strong>
                <div class="output-panel preserve">{{ $check['expected'] }}</div>
            @else
                @if(isset($check['options']))
                    <fieldset aria-labelledby="task-{{ $loop->index }}">
                        @foreach($check['options'] as $option)
                            <label class="guide-tick">
                                <input class="form-check-input" type="radio" name="choice-{{ $loop->parent->index }}" data-feedback="{{ $option[2] }}" value="{{ $option[1] ? 'yes' : 'no' }}">
                                {{ $option[0] }}
                            </label>
                        @endforeach
                    </fieldset>
                @else
                    <textarea class="form-control" rows="{{ isset($check['exact']) ? 2 : 4 }}" aria-labelledby="task-{{ $loop->index }}" placeholder="Write your answer here" data-answer="{{ $check['exact'] ?? '' }}"></textarea>
                @endif
                <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-check hidden>{{ isset($check['exact']) || isset($check['options']) ? 'Check answer' : 'Compare my answer' }}</button>
                <p role="status" class="small mt-2" data-feedback-message></p>
            @endif
            <details class="mt-2"><summary>Hint</summary><p>{{ $check['hint'] }}</p></details>
            <details class="mt-2" data-solution>
                <summary>Explained solution</summary>
                <p>{{ $check['answer'] }}</p>
                @if(isset($check['solution']))
                    <x-code-block :language="$check['language'] ?? 'php'" :code="$check['solution']" label="Solution" />
                @endif
            </details>
        </div>
    @endforeach
</section>
