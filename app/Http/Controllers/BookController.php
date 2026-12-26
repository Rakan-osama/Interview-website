<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Note;
use App\Models\ReadingProgress;
use App\Models\Skill;
use App\Models\Task;
use App\Models\User;
use App\Enums\ReadingStatus;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? mb_substr(trim($request->query('q')), 0, 120) : '';
        $level = $request->query('level');
        $skill = $request->query('skill');
        $status = $request->query('status');
        $status = is_string($status) ? ReadingStatus::tryFrom($status) : null;
        $level = in_array($level, Book::LEVELS, true) ? $level : '';
        $skills = Skill::whereHas('books')->orderBy('name')->pluck('name');
        $skill = $skills->containsStrict($skill) ? $skill : '';

        $ownerProgress = fn ($query) => $query->where('user_id', $request->user()->id);
        $books = Book::with(['skills', 'readingProgress' => $ownerProgress])
            ->when($search !== '', function ($query) use ($search) {
                $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
                $query->where(fn ($matches) => $matches->whereRaw("title LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("author LIKE ? ESCAPE '!'", [$pattern]));
            })
            ->when($level !== '', fn ($query) => $query->where('level', $level))
            ->when($skill !== '', fn ($query) => $query->whereHas('skills', fn ($skills) => $skills->where('name', $skill)))
            ->when($status, fn ($query) => $query->whereHas('readingProgress', fn ($progress) => $ownerProgress($progress)->where('status', $status->value)))
            ->orderBy('position')->orderBy('title')->orderBy('id')->paginate(12)
            ->appends(array_filter(['q' => $search, 'level' => $level, 'skill' => $skill, 'status' => $status?->value]));

        return view('books', compact('search', 'books', 'skills', 'level', 'skill', 'status'));
    }

    public function show(Request $request, Book $book): View
    {
        $book->load(['tracks', 'skills']);
        $owner = $request->user();
        $progress = $book->readingProgress()->where('user_id', $owner->id)->first();
        $notes = Note::ownedBy($owner)->published()->where('book_id', $book->id)
            ->orderByDesc('pinned')->latest('updated_at')->get(['id', 'title']);
        $tasks = Task::ownedBy($owner)->where('book_id', $book->id)
            ->orderBy('position')->orderBy('id')->get(['id', 'title', 'status']);

        return view('books.show', compact('book', 'progress', 'notes', 'tasks'));
    }

    public function saveProgress(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validateWithBag('readingProgress', [
            'status' => ['required', Rule::enum(ReadingStatus::class)],
            'page' => ['nullable', 'integer', 'min:0', 'max:'.($book->page_count ?? 0)],
            'chapter' => ['nullable', 'integer', Rule::in(array_keys($book->chapters()))],
            'started_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01', 'before_or_equal:today'],
            'completed_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01', 'before_or_equal:today'],
        ]);
        $owner = $request->user();
        $status = ReadingStatus::from($data['status']);

        $this->changeReadingRecord($owner, $book, function (ReadingProgress $progress) use ($book, $data, $status): void {
            $completed = $status === ReadingStatus::Completed
                ? ($data['completed_on'] ?? $progress->completed_on?->toDateString() ?? today()->toDateString())
                : null;
            $started = $status === ReadingStatus::WantToRead
                ? null
                : ($data['started_on'] ?? $progress->started_on?->toDateString() ?? $completed ?? today()->toDateString());
            if ($completed !== null && $started > $completed) {
                throw ValidationException::withMessages(['completed_on' => 'Completion must be on or after the start date.'])
                    ->errorBag('readingProgress');
            }
            $page = match ($status) {
                ReadingStatus::WantToRead => 0,
                ReadingStatus::Reading => (int) ($data['page'] ?? $progress->page ?? 0),
                ReadingStatus::Completed => $book->page_count ?? 0,
            };
            $percent = $book->page_count ? (int) floor(100 * $page / $book->page_count) : 0;
            $progress->fill([
                'status' => $status,
                'page' => $page,
                'chapter' => $status === ReadingStatus::WantToRead ? null : ($data['chapter'] ?? null),
                'started_on' => $started,
                'completed_on' => $completed,
                'percent' => $status === ReadingStatus::Completed ? 100 : $percent,
            ]);
        });

        return to_route('books.show', $book)->with('reading_status', 'Reading progress saved');
    }

    public function savePlan(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validateWithBag('readingPlan', ['personal_plan' => ['present', 'nullable', 'string', 'max:5000']]);
        $this->changeReadingRecord($request->user(), $book, function (ReadingProgress $progress) use ($data): void {
            $progress->personal_plan = $data['personal_plan'];
        });

        return to_route('books.show', $book)->with('plan_status', 'Reading plan saved');
    }

    private function changeReadingRecord(User $owner, Book $book, Closure $change): void
    {
        DB::transaction(function () use ($owner, $book, $change): void {
            User::whereKey($owner->id)->lockForUpdate()->firstOrFail(['id']);
            $progress = ReadingProgress::firstOrNew(['user_id' => $owner->id, 'book_id' => $book->id]);
            $change($progress);
            if ($progress->exists || $progress->status !== null || $progress->personal_plan !== null) {
                $progress->save();
            }
        }, attempts: 3);
    }
}
