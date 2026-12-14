@php
    $initialPlan = $progress?->personal_plan ?? implode("\n", $book->reading_plan['steps'] ?? []);
    $plan = old('personal_plan', $initialPlan);
@endphp
<x-card class="mb-3">
    <h2 class="h6">My reading plan</h2>
    @if (session('plan_status'))
        <p role="status" class="alert alert-success">{{ session('plan_status') }}</p>
    @endif
    <form method="post" action="{{ route('books.plan', $book) }}">
        @csrf
        @method('PUT')
        <label for="personal-reading-plan" class="form-label">Reading steps</label>
        <textarea class="form-control mb-2" id="personal-reading-plan" name="personal_plan" rows="5" maxlength="5000">{{ "\n".(is_string($plan) ? $plan : $initialPlan) }}</textarea>
        @error('personal_plan', 'readingPlan') <x-alert type="danger">{{ $message }}</x-alert> @enderror
        <x-button>Save reading plan</x-button>
    </form>
</x-card>
