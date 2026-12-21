@extends('layouts.workspace')
@section('title', 'Books')
@section('page')
<form method="get" action="{{ route('books') }}" class="filter-strip d-flex flex-wrap align-items-end gap-2 mb-3">
    <label>Title or author<input class="form-control" type="search" maxlength="120" name="q" value="{{ $search }}"></label>
    <div>
        <label for="book-skill" class="form-label">Skill</label>
        <select id="book-skill" name="skill" class="form-select">
            <option value="">All skills</option>
            @foreach ($skills as $value)
                <option value="{{ $value }}" @selected($skill === $value)>{{ $value }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="book-level" class="form-label">Level</label>
        <select id="book-level" name="level" class="form-select">
            <option value="">All levels</option>
            @foreach (\App\Models\Book::LEVELS as $value)
                <option value="{{ $value }}" @selected($level === $value)>{{ $value }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="book-status" class="form-label">Reading status</label>
        <select id="book-status" name="status" class="form-select">
            <option value="">All statuses</option>
            @foreach (\App\Enums\ReadingStatus::cases() as $value)
                <option value="{{ $value->value }}" @selected($status === $value)>{{ $value->label() }}</option>
            @endforeach
        </select>
    </div>
    <x-button>Filter</x-button>
    @if ($search !== '' || $skill !== '' || $level !== '' || $status)
        <a href="{{ route('books') }}" class="btn btn-outline-secondary">Clear filters</a>
    @endif
</form>
<div class="grid-cards mb-3">
@forelse ($books as $book)
    <x-card class="shelf-book">
        <h2 class="book-cover" style="--cover:{{ ['#31266e','#07586a','#813464','#1f5047','#304888'][$book->id%5] }}">
            <i class="bi bi-book" aria-hidden="true"></i>
            <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h2>
        <p class="text-body-secondary small">{{ $book->author }} · {{ $book->edition }}</p>
        @if ($book->summary)<p>{{ $book->summary }}</p>@endif
        <div class="d-flex flex-wrap gap-2 small">
            <x-badge>{{ $book->level }}</x-badge>
            @foreach ($book->skills as $subject)
                <a href="{{ route('books', ['skill' => $subject->name]) }}">{{ $subject->name }}</a>
            @endforeach
        </div>
        @php($progress = $book->readingProgress->first())
        @if ($progress?->status)
            <p class="small mt-2 mb-0">{{ $progress->status->label() }} · {{ $progress->percent }}%</p>
            <x-progress class="mt-2" :percent="$progress->percent" :label="$book->title" />
        @endif
    </x-card>
@empty
    <x-empty icon="book" :title="$search !== '' || $skill !== '' || $level !== '' || $status ? 'No matching books' : 'No books in your library'" />
@endforelse
</div>
{{ $books->links() }}
@endsection
