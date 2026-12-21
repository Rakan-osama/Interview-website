<x-card class="mb-2" data-task-id="{{ $task->id }}">
    <div class="d-flex align-items-start gap-2">
        <input type="checkbox" class="form-check-input flex-shrink-0" data-task-check hidden
            aria-label="Completed · {{ $task->title }}" @checked($task->status->value === 'done')>
        <span data-task-drag draggable="true" aria-hidden="true" title="Drag task"><i class="bi bi-grip-vertical"></i></span>
        <h3 class="h6 text-break mb-1"><a href="{{ route('tasks.edit', $task) }}">{{ $task->title }}</a></h3>
    </div>
    @if ($task->description)<p class="small text-break preserve mb-2">{{ $task->description }}</p>@endif
    <div class="small text-body-secondary d-flex flex-wrap gap-2 mb-2">
        <span class="signal tone-{{ ['low'=>'info','normal'=>'progress','high'=>'review'][$task->priority] ?? 'info' }}">{{ \App\Models\Task::PRIORITIES[$task->priority] ?? ucfirst($task->priority) }} priority</span>
        @if ($task->due_date)
            <span>Due <time datetime="{{ $task->due_date->toDateString() }}">{{ $task->due_date->toFormattedDateString() }}</time></span>
        @endif
        @if ($task->completed_at)
            <span>Completed <time datetime="{{ $task->completed_at->toIso8601String() }}">{{ $task->completed_at->toFormattedDateString() }}</time></span>
        @endif
        @if ($task->lesson && !$task->lesson->retired_at)
            <a class="text-break" href="{{ route('lessons.show', [$task->lesson->group->track->slug, $task->lesson->slug]) }}">{{ $task->lesson->title }}</a>
        @elseif ($task->lesson)
            <span class="text-break">{{ $task->lesson->title }} (archived)</span>
        @elseif ($task->track)
            <a class="text-break" href="{{ route('tracks.show', $task->track->slug) }}">{{ $task->track->title }}</a>
        @endif
        @if ($task->book)<a class="text-break" href="{{ route('books.show', $task->book) }}">{{ $task->book->title }}</a>@endif
    </div>
    <form method="post" action="{{ route('tasks.move', $task) }}" data-task-move class="d-flex flex-wrap gap-2">
        @csrf
        @method('PATCH')
        <input type="hidden" name="from_status" value="{{ $task->status->value }}">
        <input type="hidden" name="before_task" value="">
        <input type="hidden" name="reorder" value="0">
        <label class="visually-hidden" for="task-status-{{ $task->id }}">Status for {{ $task->title }}</label>
        <select class="form-select form-select-sm w-auto" id="task-status-{{ $task->id }}" name="status">
            @foreach (\App\Enums\TaskStatus::cases() as $option)
                <option value="{{ $option->value }}" @selected($task->status === $option)>{{ $option->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Move</button>
    </form>
</x-card>
