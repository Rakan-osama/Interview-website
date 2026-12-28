<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Lesson;
use App\Models\Note;
use App\Models\Tag;
use App\Models\Track;
use App\Support\ImportedNoteDocument;
use App\Support\NoteMarkdown;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $lib=new \App\Services\Notes\LibraryQuery($request->user());
        $f=$lib::filters($request->query());
        $query=$lib->query($f);
        $review=$f['review']??'';
        $prefs=$lib::preferences($request->only(['sort','view','group']))+$lib->preferences+['sort'=>'recent','view'=>'grid','group'=>'collection','expanded'=>[],'collapsed'=>false,'more'=>false];
        if(!$request->has('sort')){
            if(isset($f['q']))$prefs['sort']='relevance';
        }
        if($prefs['sort']==='viewed')$prefs['sort']='recent';
        if($prefs['group']==='status')$prefs['group']='collection';
        if($request->routeIs('notes.review')){
            if($request->integer('note'))$query->whereKey($request->integer('note'));
            $page=$query->whereNotNull('content')->latest('updated_at')->paginate(30)->withQueryString();
            $states=DB::table('note_review_states')->whereIn('note_id',$page->getCollection()->modelKeys())->get()->groupBy('note_id');
            $cards=[];
            foreach($page as $n){
                $doc=(new \App\Services\Notes\Document)->check($n->content);
                foreach($doc->reviews as $key=>$block){
                    $state=$states->get($n->id,collect())->firstWhere('block_id',$key);
                    if(in_array($review,['revision','understood'],true)&&$state?->status!==$review)continue;
                    $cards[]=['id'=>$n->id,'title'=>$n->title,'block'=>$block,'state'=>$state];
                }
            }
            return view('notes.review',compact('cards','page'));
        }
        return view('notes',compact('lib','f','prefs')+$lib->page($f,$prefs)+$lib->navigation());
    }

    public function create(Request $request): View
    {
        $n=new Note(['track_id'=>$request->integer('track') ?: null]);
        if($id=$request->integer('collection'))$n->collection_id=DB::table('note_collections')->where(['user_id'=>$request->user()->id,'id'=>$id])->value('id');
        if($lesson=Lesson::whereNull('retired_at')->find($request->integer('lesson'))){$n->lesson_id=$lesson->id;$n->track_id=$lesson->group->track_id;}
        return $this->form($n);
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
        $note = Note::ownedBy($request->user())->with(Note::CONTEXT)->findOrFail($note);

        if(!$note->is_draft&&!$request->boolean('preview'))DB::table('notes')->where('id',$note->id)->update(['last_viewed_at'=>now()]);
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

    public function preview(Request $request): \Illuminate\Http\Response
    {
        $input = $request->validate(['body'=>['required', 'string', 'max:20000']]);

        return response(NoteMarkdown::render($input['body']))->header('Cache-Control', 'private, no-store');
    }

    public function storeForLesson(Request $request, Track $track, Lesson $lesson): RedirectResponse
    {
        abort_if($lesson->retired_at !== null, 404);
        $request->merge([
            'title' => $request->input('title', $lesson->title),
            'lesson_id' => $lesson->id, 'track_id' => $track->id, 'book_id' => null,
        ]);
        $note = new Note;
        $note->user_id = $request->user()->id;
        $this->save($request, $note);

        return to_route('lessons.show', [$track->slug, $lesson->slug])->withFragment('notes');
    }

    public function update(Request $request, string $note): RedirectResponse
    {
        $record=Note::ownedBy($request->user())->findOrFail($note);
        abort_if($record->schema_version,409);
        $this->save($request, $record);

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
        $lessons = DB::table('lessons as l')->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->where(fn ($query) => $query->whereNull('l.retired_at')->orWhere('l.id', $note->lesson_id))
            ->orderBy('l.title')->get(['l.id', 'l.title', 'g.track_id'])->groupBy('track_id');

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
            abort_if($record->schema_version,409);
            $record->fill(Arr::only($data, ['title', 'body']) + [
                'lesson_id' => $lessonId, 'track_id' => $trackId, 'book_id' => $data['book_id'] ?? null,
                'body_is_markdown' => true, 'pinned' => $request->boolean('pinned'),
            ])->save();
            if ($tags->isNotEmpty()) {
                Tag::upsert($tags->map(fn (string $name) => ['user_id' => $record->user_id, 'name' => $name])->all(),
                    ['user_id', 'name'], ['name']);
            }
            \App\Services\Notes\Workspace::syncIds($record->tags(), Tag::where('user_id', $record->user_id)->whereIn('name', $tags)->pluck('id')->all());
            \App\Services\Notes\LibraryIndex::reindex($record,true);
        }, attempts: 3);
    }
}
