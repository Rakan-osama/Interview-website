<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Lesson;
use App\Models\Note;
use App\Models\Tag;
use App\Models\Track;
use App\Support\ImportedNoteDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NoteController extends Controller
{
    private const CONTEXT = [
        'tags', 'book:id,title', 'lesson:id,title,slug,retired_at,lesson_group_id',
        'lesson.group:id,track_id', 'lesson.group.track:id,slug',
    ];

    public function index(Request $request): View
    {
        $owner = $request->user();
        $search = is_string($request->query('q')) ? Str::substr(trim($request->query('q')), 0, 160) : '';
        $tag = is_string($request->query('tag')) ? Str::substr($request->query('tag'), 0, 40) : '';
        $query = Note::ownedBy($owner)->with(self::CONTEXT)
            ->select(['notes.id', 'notes.title', 'notes.pinned', 'notes.updated_at', 'notes.lesson_id', 'notes.track_id', 'notes.book_id'])
            ->selectRaw('SUBSTR(notes.body, 1, 161) AS body');

        if ($search !== '') {
            $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $matchingImports = Note::ownedBy($owner)->whereNotNull('document')->where('body_is_markdown', false)
                ->get(['id', 'document'])->filter(fn (Note $note) => Str::contains(
                    Str::lower(ImportedNoteDocument::text($note->document ?? [])), Str::lower($search)
                ))->modelKeys();
            $query->where(function ($matches) use ($pattern, $matchingImports): void {
                $matches->whereRaw("title LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("body LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereIn('id', $matchingImports);
            });
        }
        if ($tag !== '') {
            $query->whereHas('tags', fn ($tags) => $tags->where(['user_id' => $owner->id, 'name' => $tag]));
        }

        $notes = $query->orderByDesc('pinned')->latest('updated_at')->orderByDesc('id')->paginate(15)
            ->appends(array_filter(['q' => $search, 'tag' => $tag], fn (string $filter) => $filter !== ''));
        $notes->getCollection()->whereNull('lesson_id')->load('track:id,title,slug');
        $tags = Tag::where('user_id', $owner->id)->whereHas('notes', fn ($notes) => $notes->ownedBy($owner))
            ->orderBy('name')->pluck('name');

        return view('notes', compact('notes', 'tags', 'search', 'tag'));
    }

    public function create(): View
    {
        return $this->form(new Note);
    }

    public function createForLesson(Track $track, Lesson $lesson): View
    {
        abort_if($lesson->retired_at !== null, 404);
        $note = new Note(['title' => $lesson->title, 'track_id' => $track->id, 'lesson_id' => $lesson->id]);

        return $this->form($note)->with('returnToLesson', route('lessons.show', [$track->slug, $lesson->slug]).'#notes');
    }

    public function createForBook(Book $book): View
    {
        return $this->form(new Note(['title' => $book->title, 'book_id' => $book->id]))
            ->with('returnToBook', route('books.show', $book));
    }

    public function show(Request $request, string $note): View
    {
        $note = Note::ownedBy($request->user())->with(self::CONTEXT)->findOrFail($note);
        if ($note->lesson_id === null) {
            $note->load('track:id,title,slug');
        }

        return view('notes.show', compact('note'));
    }

    public function edit(Request $request, string $note): View
    {
        return $this->form(Note::ownedBy($request->user())->with('tags')->findOrFail($note));
    }

    public function store(Request $request): RedirectResponse
    {
        $note = new Note;
        $note->user_id = $request->user()->id;
        $this->save($request, $note);

        return to_route('notes')->with('note_status', 'Note created');
    }

    public function update(Request $request, string $note): RedirectResponse
    {
        $this->save($request, Note::ownedBy($request->user())->findOrFail($note));

        return to_route('notes')->with('note_status', 'Note updated');
    }

    public function destroy(Request $request, string $note): RedirectResponse
    {
        Note::ownedBy($request->user())->findOrFail($note)->delete();

        return to_route('notes')->with('note_status', 'Note deleted');
    }

    private function form(Note $note): View
    {
        $tracks = Track::orderBy('title')->get(['id', 'title']);
        $books = Book::orderBy('position')->orderBy('title')->get(['id', 'title']);
        $lessons = Lesson::with('group:id,track_id')->where(fn ($query) => $query->whereNull('retired_at')
            ->orWhere('id', $note->lesson_id))->orderBy('title')
            ->get(['id', 'title', 'lesson_group_id', 'retired_at'])
            ->groupBy(fn (Lesson $lesson) => $lesson->group->track_id);

        return view('notes.form', compact('note', 'tracks', 'lessons', 'books'));
    }

    private function save(Request $request, Note $note): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:20000'],
            'pinned' => ['sometimes', 'boolean'],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
            'track_id' => ['nullable', 'integer', 'exists:tracks,id'],
            'book_id' => ['nullable', 'integer', 'exists:books,id'],
            'tags' => ['nullable', 'string', 'max:600'],
        ]);
        $trackId = $data['track_id'] ?? null;
        $lessonId = $data['lesson_id'] ?? null;
        if ($lessonId !== null) {
            $lesson = Lesson::with('group')->findOrFail($lessonId);
            if ($lesson->retired_at !== null && $lesson->id !== $note->lesson_id) {
                throw ValidationException::withMessages(['lesson_id' => 'Choose an active lesson.']);
            }
            if ($trackId !== null && (int) $trackId !== $lesson->group->track_id) {
                throw ValidationException::withMessages(['lesson_id' => 'Choose a lesson in the selected track.']);
            }
            $trackId = $lesson->group->track_id;
        }
        $tags = collect(explode(',', $data['tags'] ?? ''))
            ->map(fn (string $tag) => Str::lower(trim($tag)))->filter(fn (string $tag) => $tag !== '')
            ->uniqueStrict()->sort()->values();
        validator(['tags' => $tags->all()], ['tags' => 'array|max:12', 'tags.*' => 'string|max:40'])->validate();

        DB::transaction(function () use ($note, $data, $lessonId, $trackId, $tags, $request): void {
            $record = $note->exists
                ? Note::ownedBy($request->user())->lockForUpdate()->findOrFail($note->id)
                : $note;
            $record->fill(Arr::only($data, ['title', 'body']) + [
                'lesson_id' => $lessonId, 'track_id' => $trackId, 'book_id' => $data['book_id'] ?? null,
                'body_is_markdown' => true, 'pinned' => $request->boolean('pinned'),
            ])->save();
            if ($tags->isNotEmpty()) {
                Tag::upsert($tags->map(fn (string $name) => ['user_id' => $record->user_id, 'name' => $name])->all(),
                    ['user_id', 'name'], ['name']);
            }
            $record->tags()->sync(Tag::where('user_id', $record->user_id)->whereIn('name', $tags)->pluck('id'));
        }, attempts: 3);
    }
}
