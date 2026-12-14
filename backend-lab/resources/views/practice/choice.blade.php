@if ($attempt)
    <x-alert :type="$attempt->is_correct ? 'success' : 'warning'">
        {{ $attempt->is_correct ? 'Correct' : 'Incorrect' }}
    </x-alert>
    <ul class="list-unstyled">
        @foreach ($options->sortBy('position') as $option)
            <li class="mb-3">
                <span>{{ $option->text }}</span>
                @if ($option->is_correct)
                    <strong class="ms-1">Correct option</strong>
                @endif
                @if ($attempt->selectedOptions->contains($option))
                    <span class="ms-1 small">Your selection</span>
                @endif
                <p class="small mb-0">{{ $option->rationale }}</p>
            </li>
        @endforeach
    </ul>
    @include('practice.reference')
    @foreach ($alternateFeedback as $alternate)
        <details class="mb-3">
            <summary>Alternate explanation</summary>
            @include('practice.reference', ['variant' => $alternate, 'referenceAnswer' => $alternate->referenceAnswer()])
        </details>
    @endforeach
    @unless ($variant->isWithdrawn())
        <a href="{{ route('practice.show', array_filter([$track->slug, $lesson->slug, $variant, 'review' => $reviewMode])) }}">Try again</a>
    @endunless
@else
    <form method="post" action="{{ route('practice.attempt', array_filter([$track->slug, $lesson->slug, $variant, 'review' => $reviewMode])) }}">
        @csrf
        <input type="hidden" name="submission_id" value="{{ $submissionId }}">
        <fieldset class="mb-3">
            <legend class="fs-6">{{ $variant->question->type === \App\Enums\QuestionType::SingleChoice ? 'Choose one option' : 'Choose all that apply' }}</legend>
            @foreach ($options as $option)
                <div class="form-check mb-2">
                    <input class="form-check-input" id="option-{{ $option->id }}" name="options[]" value="{{ $option->id }}"
                           type="{{ $variant->question->type === \App\Enums\QuestionType::SingleChoice ? 'radio' : 'checkbox' }}"
                           @checked(in_array($option->id, (array) old('options'), true) || in_array((string) $option->id, (array) old('options'), true))>
                    <label class="form-check-label" for="option-{{ $option->id }}">{{ $option->text }}</label>
                </div>
            @endforeach
            @foreach ($errors->all() as $error)
                <p class="text-danger mb-1">{{ $error }}</p>
            @endforeach
        </fieldset>
        <x-button>Check answer</x-button>
    </form>
@endif
