<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Book;
use App\Models\Lesson;
use App\Models\Task;
use App\Models\Track;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $owner = $request->user();
        $rows = Task::ownedBy($owner)->with([
            'book:id,title', 'lesson:id,title,slug,retired_at,lesson_group_id', 'lesson.group:id,track_id', 'lesson.group.track:id,slug',
        ])->orderBy('position')->orderBy('id')->get();
        $rows->whereNull('lesson_id')->load('track:id,title,slug');
        $tasks = $rows->groupBy(fn (Task $task) => $task->status->value);
        $showSuggestion = $request->boolean('suggest');
        $suggestion = $showSuggestion ? $this->suggestion($owner) : null;

        return view('tasks', compact('tasks', 'showSuggestion', 'suggestion'));
    }

    public function create(): View
    {
        return $this->form(new Task);
    }

    public function createForBook(Book $book): View
    {
        return $this->form(new Task(['title' => $book->title, 'book_id' => $book->id]))
            ->with('returnToBook', route('books.show', $book));
    }

    public function edit(Request $request, string $task): View
    {
        return $this->form(Task::ownedBy($request->user())->findOrFail($task));
    }

    public function store(Request $request): RedirectResponse
    {
        $owner = $request->user();
        $this->lockBoard($owner, function () use ($request, $owner): void {
            $task = new Task;
            $task->user_id = $owner->id;
            $this->save($request, $task);
        });

        return to_route('tasks')->with('task_status', 'Task created');
    }

    public function update(Request $request, string $task): RedirectResponse
    {
        $owner = $request->user();
        $this->lockBoard($owner, fn () => $this->save($request, Task::ownedBy($owner)->findOrFail($task)));

        return to_route('tasks')->with('task_status', 'Task updated');
    }

    public function destroy(Request $request, string $task): RedirectResponse
    {
        $owner = $request->user();
        $this->lockBoard($owner, fn () => Task::ownedBy($owner)->findOrFail($task)->delete());

        return to_route('tasks')->with('task_status', 'Task deleted');
    }

    public function confirmSuggestion(Request $request): RedirectResponse
    {
        $data = $request->validate(['lesson_id' => ['required', 'integer', 'min:1'], 'confirmed' => ['accepted']]);
        $owner = $request->user();
        $lessonId = (int) $data['lesson_id'];
        $status = $this->lockBoard($owner, function () use ($owner, $lessonId): string {
            if (Task::withTrashed()->ownedBy($owner)->where('suggested_lesson_id', $lessonId)->exists()) {
                return 'This suggestion was already added';
            }
            $lesson = $this->suggestion($owner);
            if ($lesson?->id !== $lessonId) {
                throw ValidationException::withMessages(['suggestion' => 'This suggestion has changed. Request a new preview.']);
            }
            $task = new Task([
                'title' => 'Study '.$lesson->title,
                'priority' => 'normal',
                'lesson_id' => $lesson->id,
                'track_id' => $lesson->group->track_id,
            ]);
            $task->user_id = $owner->id;
            $task->suggested_lesson_id = $lesson->id;
            $task->position = $this->nextPosition($owner, TaskStatus::Todo);
            $task->changeStatus(TaskStatus::Todo);
            $task->save();

            return 'Suggested task added';
        });

        return to_route('tasks')->with('task_status', $status);
    }

    public function move(Request $request, string $task): RedirectResponse
    {
        $owner = $request->user();
        $this->lockBoard($owner, function () use ($request, $task, $owner): void {
            $record = Task::ownedBy($owner)->findOrFail($task);
            $move = $request->validate([
                'status' => ['required', Rule::enum(TaskStatus::class)],
                'from_status' => ['required', Rule::enum(TaskStatus::class)],
                'before_task' => ['nullable', 'integer', 'min:1'],
                'reorder' => ['sometimes', 'boolean'],
            ]);
            $previous = $record->status;
            $status = TaskStatus::from($move['status']);
            if ($move['from_status'] !== $previous->value) {
                throw ValidationException::withMessages(['status' => 'The task has moved. Refresh the board and try again.']);
            }
            $before = isset($move['before_task']) ? (string) $move['before_task'] : null;
            if ($previous === $status && $before === null && !$request->boolean('reorder')) {
                return;
            }
            $destination = $this->column($owner, $status, $record);
            $at = $before === null ? $destination->count() : $destination->search(fn (Task $item) => (string) $item->id === $before);
            if ($at === false) {
                throw ValidationException::withMessages(['status' => 'The drop position is no longer available. Refresh the board and try again.']);
            }
            $record->changeStatus($status);
            if ($record->isDirty()) {
                $record->save();
            }
            $destination->splice($at, 0, [$record]);
            $this->savePositions($destination);
            if ($previous !== $status) {
                $this->savePositions($this->column($owner, $previous, $record));
            }
        });

        return to_route('tasks')->with('task_status', 'Task moved');
    }

    private function form(Task $task): View
    {
        $tracks = Track::orderBy('title')->get(['id', 'title']);
        $books = Book::orderBy('title')->get(['id', 'title']);
        $lessons = Lesson::with('group:id,track_id')->where(fn ($query) => $query->whereNull('retired_at')
            ->orWhere('id', $task->lesson_id))->orderBy('title')
            ->get(['id', 'title', 'lesson_group_id', 'retired_at'])
            ->groupBy(fn (Lesson $lesson) => $lesson->group->track_id);

        return view('tasks.form', compact('task', 'tracks', 'books', 'lessons'));
    }

    private function save(Request $request, Task $task): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'priority' => ['required', Rule::in(array_keys(Task::PRIORITIES))],
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'due_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
            'track_id' => ['nullable', 'integer', 'exists:tracks,id'],
            'book_id' => ['nullable', 'integer', 'exists:books,id'],
        ]);
        $trackId = $data['track_id'] ?? null;
        $lessonId = $data['lesson_id'] ?? null;
        if ($lessonId !== null) {
            $lesson = Lesson::with('group')->findOrFail($lessonId);
            if ($lesson->retired_at !== null && $lesson->id !== $task->lesson_id) {
                throw ValidationException::withMessages(['lesson_id' => 'Choose an active lesson.']);
            }
            if ($trackId !== null && (int) $trackId !== $lesson->group->track_id) {
                throw ValidationException::withMessages(['lesson_id' => 'Choose a lesson in the selected track.']);
            }
            $trackId = $lesson->group->track_id;
        }
        $status = TaskStatus::from($data['status']);
        if (!$task->exists || $task->status !== $status) {
            $task->position = $this->nextPosition($request->user(), $status);
        }
        $task->changeStatus($status);
        $task->fill(Arr::only($data, ['title', 'priority']) + [
            'lesson_id' => $lessonId, 'track_id' => $trackId, 'book_id' => $data['book_id'] ?? null,
            'description' => $data['description'] ?? null, 'due_date' => $data['due_date'] ?? null,
        ])->save();
    }

    private function nextPosition(User $owner, TaskStatus $status): int
    {
        return Task::ownedBy($owner)->where('status', $status->value)->max('position') + 1;
    }

    private function suggestion(User $owner): ?Lesson
    {
        $confirmed = Task::withTrashed()->ownedBy($owner)->whereNotNull('suggested_lesson_id')->select('suggested_lesson_id');
        $planned = Task::ownedBy($owner)->where('status', '!=', TaskStatus::Done->value)->whereNotNull('lesson_id')->select('lesson_id');

        return Lesson::with('group:id,track_id')->join('lesson_groups', 'lesson_groups.id', '=', 'lessons.lesson_group_id')
            ->join('tracks', 'tracks.id', '=', 'lesson_groups.track_id')
            ->leftJoin('lesson_progress', fn ($join) => $join->on('lesson_progress.lesson_id', '=', 'lessons.id')
                ->where('lesson_progress.user_id', $owner->id))
            ->whereNull('lessons.retired_at')->whereNull('lesson_progress.completed_at')
            ->whereNotIn('lessons.id', $confirmed)->whereNotIn('lessons.id', $planned)
            ->orderByDesc('lesson_progress.last_opened_at')
            ->orderBy('tracks.position')->orderBy('tracks.id')->orderBy('lesson_groups.position')->orderBy('lesson_groups.id')
            ->orderBy('lessons.position')->orderBy('lessons.id')->first(['lessons.*']);
    }

    private function column(User $owner, TaskStatus $status, Task $except): Collection
    {
        return Task::ownedBy($owner)->where('status', $status->value)->whereKeyNot($except->id)
            ->orderBy('position')->orderBy('id')->get();
    }

    private function savePositions(Collection $tasks): void
    {
        $positions = [];
        foreach ($tasks as $index => $task) {
            if ($task->position != $index + 1) {
                $positions[$task->id] = $index + 1;
            }
        }
        foreach (array_chunk($positions, 200, true) as $batch) {
            $case = 'CASE id ';
            foreach ($batch as $id => $position) {
                $case .= 'WHEN '.(int) $id.' THEN '.$position.' ';
            }
            Task::where('user_id', $tasks->first()->user_id)->whereKey(array_keys($batch))
                ->update(['position' => DB::raw($case.'END')]);
        }
    }

    private function lockBoard(User $owner, Closure $write): mixed
    {
        return DB::transaction(function () use ($owner, $write) {
            User::whereKey($owner->id)->lockForUpdate()->firstOrFail(['id']);
            return $write();
        }, attempts: 3);
    }
}
