@extends('layouts.workspace')
@section('title', 'Learning Tracks')
@section('page')
<form class="d-flex gap-2 align-items-end mb-3">
    <div><x-input name="q" label="Search tracks" type="search" :value="$search" maxlength="100" /></div>
    <x-button>Search</x-button>
</form>
<div class="grid-cards mb-3">
    @forelse ($tracks as $track)
        <x-card>
            <h2>{{ $track->title }}</h2>
            <span class="muted">{{ $track->lessons }} {{ Str::plural('lesson', $track->lessons) }}</span>
        </x-card>
    @empty
        <x-empty icon="search" title="No matching tracks"><a href="/tracks">Clear search</a></x-empty>
    @endforelse
</div>
{{ $tracks->links() }}
@endsection
