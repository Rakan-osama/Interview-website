@extends('layouts.workspace')
@section('title', 'Books')
@section('page')
<div class="grid-cards mb-3">
@forelse ($books as $book)
    <x-card><h2>{{ $book->title }}</h2>{{ $book->author }}</x-card>
@empty
    <x-empty icon="book" title="No books in your library" />
@endforelse
</div>
{{ $books->links() }}
@endsection
