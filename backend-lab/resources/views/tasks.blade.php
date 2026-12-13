@extends('layouts.workspace')
@section('title', 'My Tasks')
@section('page')
<div class="grid-cards">
    @foreach (['todo' => 'To do', 'doing' => 'In progress', 'done' => 'Done'] as $status => $label)
        <section>
            <h2>{{ $label }} <span class="muted ms-1">{{ count($tasks[$status] ?? []) }}</span></h2>
            @forelse ($tasks[$status] ?? [] as $task)
                <x-card class="mb-2">{{ $task->title }}</x-card>
            @empty
                <p class="muted">No tasks</p>
            @endforelse
        </section>
    @endforeach
</div>
@endsection
