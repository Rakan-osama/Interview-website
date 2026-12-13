@extends('layouts.workspace')
@section('title', 'Dashboard')
@section('page')
<p class="muted">Signed in as {{ $user->name }}</p>
<div class="grid-cards mb-3">
    @foreach ([['Completed lessons', $completed.' / '.$total, 'check2-circle'], ['Open tasks', $openTasks, 'kanban'], ['Saved notes', $notes, 'journal-text']] as [$label, $value, $icon])
        <x-card>
            <div class="d-flex justify-content-between muted">{{ $label }} <i class="bi bi-{{ $icon }}"></i></div>
            <div class="metric mt-2">{{ $value }}</div>
        </x-card>
    @endforeach
</div>
<x-card>
    <h2>Learning progress</h2>
    <div class="progress my-3" role="progressbar" aria-label="Lessons completed" aria-valuenow="{{ $completed }}" aria-valuemin="0" aria-valuemax="{{ max(1, $total) }}">
        <div class="progress-bar" style="width: {{ 100 * $completed / max(1, $total) }}%"></div>
    </div>
    <x-button href="/tracks">Browse tracks <i class="bi bi-arrow-right ms-1"></i></x-button>
</x-card>
@endsection
