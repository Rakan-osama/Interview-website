@php
    $oldDraft = old('written_draft', $draft ?? '');
    $draftBody = is_string($oldDraft) ? $oldDraft : ($draft ?? '');
    $isCode = isset($referenceAnswer['code'])
        || \App\Support\CodeLanguage::mode($artifact['language'] ?? null, $artifact['content'] ?? '') !== null;
@endphp
<form class="mb-3" method="post" action="{{ route('practice.draft', array_filter([$track->slug, $lesson->slug, $variant, 'review' => $reviewMode])) }}">
    @csrf
    @method('PUT')
    @if ($isCode)
        <label for="practice-answer" class="form-label">Your code (optional)</label>
        <div class="mb-2"><x-code-editor id="practice-answer" name="written_draft" :language="$artifact['language'] ?? 'php'" label="Your code (optional)" :code="$draftBody" :editable="true" /></div>
    @else
        <label for="practice-answer" class="form-label">Your answer (optional)</label>
        <textarea id="practice-answer" name="written_draft" class="form-control mb-2" rows="5">{{ "\n".$draftBody }}</textarea>
    @endif
    @error('written_draft')
        <x-alert type="danger">{{ $message }}</x-alert>
    @enderror
    <x-button>Save draft</x-button>
    @if (session('practice_status'))
        <span class="ms-2" role="status">{{ session('practice_status') }}</span>
    @endif
</form>
