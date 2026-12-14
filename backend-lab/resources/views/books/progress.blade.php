@php
    $field = static function (string $key, $default = ''): string {
        $value = old($key, $default);
        return is_scalar($value) ? (string) $value : '';
    };
@endphp
<x-card class="mb-3" id="reading-progress">
    <h2 class="h6">My reading progress</h2>
    @if (session('reading_status'))
        <p role="status" class="alert alert-success">{{ session('reading_status') }}</p>
    @endif
    @if ($progress?->status)
        <div class="d-flex flex-wrap align-items-center gap-2 small mb-3">
            <span>{{ $progress->status->label() }} · {{ $progress->percent }}%</span>
            <progress aria-label="Reading progress" value="{{ $progress->percent }}" max="100"></progress>
        </div>
    @endif
    @if ($errors->readingProgress->any())
        <x-alert type="danger">
            <ul class="mb-0">@foreach ($errors->readingProgress->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </x-alert>
    @endif
    <form method="post" action="{{ route('books.progress', $book) }}">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-sm">
                <label for="reading-status" class="form-label">Reading status</label>
                <select class="form-select" id="reading-status" name="status" required>
                    <option value="">Choose a status</option>
                    @foreach (\App\Enums\ReadingStatus::cases() as $option)
                        <option value="{{ $option->value }}" @selected($field('status', $progress?->status?->value) === $option->value)>{{ $option->label() }}</option>
                    @endforeach
                </select>
            </div>
            @if ($book->page_count)
                <div class="col-sm">
                    <label for="reading-page" class="form-label">Pages read out of {{ $book->page_count }}</label>
                    <input class="form-control" id="reading-page" name="page" type="number" min="0"
                           max="{{ $book->page_count }}" value="{{ $field('page', $progress?->page) }}">
                </div>
            @endif
            @if ($book->chapters())
                <div class="col-sm">
                    <label for="reading-chapter" class="form-label">Chapter bookmark</label>
                    <select class="form-select" id="reading-chapter" name="chapter">
                        <option value="">No selected chapter</option>
                        @foreach ($book->chapters() as $number => $chapter)
                            <option value="{{ $number }}" @selected($field('chapter', $progress?->chapter) === (string) $number)>{{ $number }}. {{ $chapter }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm">
                <label for="reading-started" class="form-label">Started on</label>
                <input type="date" class="form-control" id="reading-started" name="started_on" value="{{ $field('started_on', $progress?->started_on?->toDateString()) }}">
            </div>
            <div class="col-sm">
                <label for="reading-completed" class="form-label">Completed on</label>
                <input type="date" class="form-control" id="reading-completed" name="completed_on" value="{{ $field('completed_on', $progress?->completed_on?->toDateString()) }}">
            </div>
        </div>
        <x-button>Save progress</x-button>
    </form>
</x-card>
