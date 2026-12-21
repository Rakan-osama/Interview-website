@extends('layouts.workspace')
@section('title', 'My Tasks')
@push('scripts')
    <script defer src="/assets/js/task-board.js"></script>
@endpush
@section('page')
@if (session('task_status'))
    <p role="status" class="alert alert-success">{{ session('task_status') }}</p>
@endif
@error('status') <x-alert type="danger">{{ $message }}</x-alert> @enderror
@error('suggestion') <x-alert type="danger">{{ $message }}</x-alert> @enderror
@error('confirmed') <x-alert type="danger">{{ $message }}</x-alert> @enderror
<div class="d-flex flex-wrap gap-2 mb-3">
    <x-button :href="route('tasks.create')">Add task</x-button>
    <a href="{{ route('tasks', ['suggest' => 1]) }}" class="btn btn-outline-secondary">Suggest a task</a>
</div>
@if ($showSuggestion)
    <x-card class="reader mb-3">
        <h2 class="h6">Suggested task</h2>
        @if ($suggestion)
            <p>Study {{ $suggestion->title }}</p>
            <form method="post" action="{{ route('tasks.suggestion.confirm') }}" class="d-flex flex-wrap gap-2">
                @csrf
                <input type="hidden" name="lesson_id" value="{{ $suggestion->id }}">
                <x-button name="confirmed" value="1">Add suggested task</x-button>
                <a class="btn btn-outline-secondary" href="{{ route('tasks') }}">Cancel</a>
            </form>
        @else
            <p class="mb-0">No lesson suggestions available.</p>
        @endif
    </x-card>
@endif
@php($total = $tasks->sum(fn ($group) => $group->count()))
<div class="d-flex gap-3 align-items-baseline justify-content-between flex-wrap">
    <h2>{{ count($tasks['done'] ?? []) }} / {{ $total }} tasks complete</h2>
    <x-view-switch target="task-layout" label="Board" icon="kanban" />
</div>
<x-progress label="Tasks complete" class="mb-3" :percent="100*count($tasks['done'] ?? [])/max(1,$total)" />
<div class="row row-cols-1 row-cols-md-3 g-3" data-task-board id="task-layout">
    @foreach (\App\Enums\TaskStatus::cases() as $status)
        <section class="col" aria-labelledby="task-column-{{ $status->value }}">
            <div class="task-column h-100 rounded p-2" data-task-column="{{ $status->value }}">
                <h2 class="h6" id="task-column-{{ $status->value }}">{{ $status->label() }} <x-badge>{{ count($tasks[$status->value] ?? []) }}</x-badge></h2>
                @forelse ($tasks[$status->value] ?? [] as $task)
                    @include('tasks.card')
                @empty
                    <p class="empty muted">No tasks in this column.</p>
                @endforelse
            </div>
        </section>
    @endforeach
</div>
@endsection
