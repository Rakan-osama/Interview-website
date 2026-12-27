<?php
namespace App\Services\Notes;

use App\Models\{Note, Tag, Track, Lesson, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

final class LibraryQuery
{
    const NAV = [
        '' => 'All notes',
        'pinned' => 'Pinned',
        'favorite' => 'Favorites',
        'viewed' => 'Recently viewed',
        'revision' => 'Needs review',
        'unorganized' => 'Unorganized',
        'edited' => 'Recently edited',
        'mastered' => 'Mastered',
        'drafts' => 'Drafts',
        'archive' => 'Archived',
        'general' => 'General',
        'books' => 'Books',
    ];
    const SMART = [
        'due' => 'Due for review',
        'php' => 'Recently added PHP',
        'diagrams' => 'Contains diagrams',
        'database' => 'Database interview questions',
        'loose' => 'Without collections',
    ];
    const SORT = [
        'recent' => 'Last edited',
        'created' => 'Recently created',
        'oldest' => 'Oldest first',
        'viewed' => 'Recently viewed',
        'title' => 'Title A–Z',
        'desc' => 'Title Z–A',
        'manual' => 'Manual order',
        'relevance' => 'Relevance',
    ];
    const GROUP = [
        'collection' => 'Collection',
        'track' => 'Learning track',
        'lesson' => 'Lesson',
        'tag' => 'Tag',
        'status' => 'Review status',
        'month' => 'Creation month',
        'none' => 'No grouping',
    ];
    const VIEWS = ['grid', 'list', 'grouped'];
    public $folders, $preferences;
    public function __construct(public User $owner)
    {
        $this->folders = DB::table('note_collections')
            ->where('user_id', $owner->id)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->keyBy('id');
        $this->preferences = json_decode(
            DB::table('note_preferences')->where('user_id', $owner->id)->value('settings') ?? '{}',
            true,
        );
        foreach ($this->folders as $f) {
            $f->path = implode(' / ', array_column($this->trail($f->id), 'name'));
        }
    }
    public function trail($id): array
    {
        $path = [];
        while ($id && isset($this->folders[$id]) && !isset($path[$id])) {
            $current = $this->folders[$id];
            $path[$id] = $current;
            $id = $current->parent_id;
        }
        return array_reverse($path);
    }
    public function descendants($id): array
    {
        return $this->folders
            ->filter(fn($f) => in_array($id, array_column($this->trail($f->id), 'id')))
            ->keys()
            ->all();
    }
    public static function preferences(array $input): array
    {
        return validator($input, [
            'view' => Rule::in(self::VIEWS),
            'sort' => Rule::in(array_keys(self::SORT)),
            'group' => Rule::in(array_keys(self::GROUP)),
            'collapsed' => 'boolean',
            'expanded' => 'array|max:2000',
            'expanded.*' => 'integer',
            'more' => 'boolean',
        ])->validate();
    }
    public static function filters(array $data): array
    {
        $data = array_filter($data, fn($v) => $v !== null && $v !== '' && $v !== []);
        $fields = validator($data, [
            'q' => 'string|max:160',
            'folder' => Rule::in(array_keys(self::NAV)),
            'smart' => Rule::in(array_keys(self::SMART)),
            'collection' => 'integer|min:1',
            'direct' => 'boolean',
            'lesson' => 'integer|min:1',
            'track' => 'integer|min:1',
            'tag' => 'string|max:40',
            'tags' => 'array|max:50',
            'tags.*' => 'integer|distinct',
            'match' => 'in:any,all',
            'types' => 'array|max:8',
            'types.*' => Rule::in(array_keys(LibraryIndex::TYPES)),
            'language' => 'string|max:48',
            'review' => 'in:revision,understood',
            'status' => Rule::in(array_keys(LibraryIndex::STATUSES)),
            'favorite' => 'boolean',
            'pinned' => 'boolean',
            'archive' => 'in:active,both,only',
            'from' => 'date_format:Y-m-d',
            'to' => 'date_format:Y-m-d',
            'date' => 'in:created,updated',
        ])->validate();
        if (isset($fields['from'], $fields['to'])) {
            Document::ensure($fields['from'] <= $fields['to'], 'Check the date range.');
        }
        return $fields;
    }
    public function query(array $f)
    {
        $q = Note::ownedBy($this->owner);
        $folder = $f['folder'] ?? '';
        $smart = $f['smart'] ?? '';
        $q->where('is_draft', $folder === 'drafts');
        if ($folder !== 'drafts') {
            $archive = $folder === 'archive' ? 'only' : $f['archive'] ?? 'active';
            if ($archive !== 'both') {
                $q->where('archived', $archive === 'only');
            }
        }
        match ($folder) {
            'pinned', 'favorite' => $q->where($folder, true),
            'mastered', 'revision' => $q->where('review_status', $folder),
            'viewed' => $q->whereNotNull('last_viewed_at'),
            'edited' => $q->whereNotNull('updated_at'),
            'books' => $q->whereNotNull('book_id'),
            'general' => $q
                ->whereNull('book_id')
                ->whereNull('lesson_id')
                ->whereNull('track_id')
                ->doesntHave('additionalLessons'),
            'unorganized' => $q->whereNull('collection_id'),
            default => null,
        };
        if ($smart === 'loose') {
            $q->whereNull('collection_id');
        }
        if ($smart === 'due') {
            $q->where('next_review_date', '<=', today()->toDateString());
        }
        if ($smart === 'php') {
            $q->where('notes.created_at', '>=', now()->subDays(30))->where(
                fn($w) => $w
                    ->whereIn(
                        'notes.id',
                        DB::table('note_languages')->where('language', 'php')->select('note_id'),
                    )
                    ->orWhereHas('tags', fn($t) => $t->where('name', 'php')),
            );
        }
        $types = $f['types'] ?? [];
        if ($smart === 'diagrams') {
            $types[] = 'diagram';
        }
        if ($smart === 'database') {
            $types[] = 'question';
            $folders = $this->folders
                ->filter(fn($v) => str_contains(Str::lower($v->path), 'database'))
                ->keys();
            $q->where(
                fn($w) => $w
                    ->whereIn('collection_id', $folders)
                    ->orWhereHas(
                        'tags',
                        fn($t) => $t->whereIn('name', ['database', 'databases', 'sql', 'mysql']),
                    )
                    ->orWhere('notes.title', 'like', '%database%')
                    ->orWhereHas('track', fn($t) => $t->where('title', 'like', '%database%')),
            );
        }
        foreach (array_unique($types) as $type) {
            $q->whereIn('notes.id', DB::table('note_content_types')->where('type', $type)->select('note_id'));
        }
        if (isset($f['language'])) {
            $q->whereIn(
                'notes.id',
                DB::table('note_languages')->where('language', $f['language'])->select('note_id'),
            );
        }
        foreach (['favorite', 'pinned'] as $field) {
            if (isset($f[$field])) {
                $q->where($field, $f[$field]);
            }
        }
        if (isset($f['status'])) {
            $q->where('review_status', $f['status']);
        }
        if (isset($f['review'])) {
            $q->whereIn(
                'notes.id',
                DB::table('note_review_states')->where('status', $f['review'])->select('note_id'),
            );
        }
        $date = ($f['date'] ?? 'updated') === 'updated' ? 'notes.updated_at' : 'notes.created_at';
        if (isset($f['from'])) {
            $q->where($date, '>=', $f['from'] . ' 00:00:00');
        }
        if (isset($f['to'])) {
            $q->where($date, '<=', $f['to'] . ' 23:59:59');
        }
        if (isset($f['collection'])) {
            $id = (int) $f['collection'];
            $q->whereIn('collection_id', !empty($f['direct']) ? [$id] : $this->descendants($id));
        }
        if (isset($f['track'])) {
            $track = $f['track'];
            $q->where(
                fn($w) => $w
                    ->where('notes.track_id', $track)
                    ->orWhereHas('lesson.group', fn($g) => $g->where('track_id', $track))
                    ->orWhereHas('additionalLessons.group', fn($g) => $g->where('track_id', $track)),
            );
        }
        if (isset($f['lesson'])) {
            $lesson = $f['lesson'];
            $q->where(
                fn($w) => $w
                    ->where('notes.lesson_id', $lesson)
                    ->orWhereHas('additionalLessons', fn($l) => $l->where('lessons.id', $lesson)),
            );
        }
        if (isset($f['tag'])) {
            $q->whereHas('tags', fn($t) => $t->where('name', $f['tag']));
        }
        if (isset($f['tags'])) {
            $ids = $f['tags'];
            $q->whereHas(
                'tags',
                fn($t) => $t->whereIn('tags.id', $ids),
                '>=',
                ($f['match'] ?? 'any') === 'all' ? count($ids) : 1,
            );
        }
        if (isset($f['q'])) {
            self::search($q, $f['q'], $this->owner);
        }
        return $q;
    }
    public static function search($q, string $term, User $owner): void
    {
        $like = '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $titles = fn($r) => $r->whereRaw("title LIKE ? ESCAPE '!'", [$like]);
        $q->where(function ($m) use ($like, $term, $owner, $titles) {
            $m->whereRaw("notes.title LIKE ? ESCAPE '!'", [$like])
                ->orWhereRaw("notes.search_text LIKE ? ESCAPE '!'", [$like])
                ->orWhere(
                    fn($old) => $old
                        ->where('schema_version', 0)
                        ->whereNull('search_text')
                        ->where(
                            fn($v) => $v
                                ->whereRaw("body LIKE ? ESCAPE '!'", [$like])
                                ->orWhereRaw("document LIKE ? ESCAPE '!'", [$like]),
                        ),
                )
                ->orWhereHas(
                    'tags',
                    fn($t) => $t
                        ->where('tags.user_id', $owner->id)
                        ->whereRaw("name LIKE ? ESCAPE '!'", [$like]),
                )
                ->orWhereIn(
                    'collection_id',
                    DB::table('note_collections')
                        ->where('user_id', $owner->id)
                        ->whereRaw("name LIKE ? ESCAPE '!'", [$like])
                        ->select('id'),
                )
                ->orWhereHas('lesson', $titles)
                ->orWhereHas('track', $titles)
                ->orWhereHas('lesson.group.track', $titles)
                ->orWhereHas('additionalLessons', $titles)
                ->orWhereHas('additionalLessons.group.track', $titles);
            if (self::fulltext($term)) {
                $m->orWhereFullText(['notes.title', 'notes.search_text'], $term);
            }
        });
    }
    private static function fulltext(string $term): bool
    {
        return DB::getDriverName() === 'mysql' && (bool) preg_match('/^[\pL\pN\s]{3,}$/u', $term);
    }
    public static function rank($q, string $term): void
    {
        $escaped = strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']);
        $q->orderByRaw(
            "CASE WHEN lower(notes.title)=lower(?) THEN 0 WHEN notes.title LIKE ? ESCAPE '!' THEN 1 WHEN notes.title LIKE ? ESCAPE '!' THEN 2 WHEN notes.search_text LIKE ? ESCAPE '!' THEN 4 ELSE 3 END",
            [$term, $escaped . '%', '%' . $escaped . '%', '%' . $escaped . '%'],
        );
        if (self::fulltext($term)) {
            $q->orderByRaw('MATCH(notes.title,notes.search_text) AGAINST (?) DESC', [$term]);
        }
    }
    public static function snippet($q, string $s): void
    {
        $pos =
            DB::getDriverName() === 'mysql'
                ? 'LOCATE(?,notes.search_text)'
                : 'instr(lower(notes.search_text),lower(?))';
        $max = DB::getDriverName() === 'mysql' ? 'GREATEST' : 'MAX';
        $q->selectRaw("CASE WHEN $pos>0 THEN substr(notes.search_text,$max(1,$pos-52),160) END AS excerpt", [
            $s,
            $s,
        ]);
    }

    public function page(array $f, array $prefs): array
    {
        $q = $this->query($f);
        $sort = $prefs['sort'];
        $group = $prefs['view'] === 'grouped' ? $prefs['group'] : 'none';
        $stats = (clone $q)->selectRaw('count(*) as aggregate, sum(pinned) as pins')->first();
        $total = (int) $stats->aggregate;
        $pins = (int) $stats->pins;
        $q->select(
            array_map(
                fn($k) => 'notes.' . $k,
                explode(
                    ' ',
                    'id user_id title summary schema_version pinned favorite archived is_draft collection_id lesson_id track_id book_id created_at updated_at review_status last_reviewed_at next_review_date last_viewed_at position revision',
                ),
            ),
        )->with(Note::CONTEXT);
        if (isset($f['q'])) {
            self::snippet($q, $f['q']);
        }
        $key = match ($group) {
            'collection' => 'notes.collection_id',
            'status' => 'notes.review_status',
            'month' => 'substr(notes.created_at,1,7)',
            'lesson', 'tag', 'track' => 'membership.bucket',
            default => 'null',
        };
        if ($key === 'membership.bucket') {
            $members = DB::table('note_tag')->selectRaw('note_id,tag_id AS bucket');
            if ($group !== 'tag') {
                $links = DB::table('notes')
                    ->where('user_id', $this->owner->id)
                    ->whereNotNull('lesson_id')
                    ->select('id as note_id', 'lesson_id')
                    ->union(DB::table('note_lesson')->select('note_id', 'lesson_id'));
                $members = DB::query()
                    ->fromSub($links, 'links')
                    ->selectRaw('note_id,links.lesson_id as bucket');
                if ($group === 'track') {
                    $members
                        ->join('lessons as l', 'l.id', '=', 'links.lesson_id')
                        ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
                        ->select(['note_id', 'g.track_id as bucket'])
                        ->union(
                            DB::table('notes')
                                ->where('user_id', $this->owner->id)
                                ->whereNotNull('track_id')
                                ->select('id as note_id', 'track_id as bucket'),
                        );
                }
            }
            $q->leftJoinSub(
                $members,
                'membership',
                fn($j) => $j->on('membership.note_id', '=', 'notes.id')->where('notes.pinned', 0),
            );
        }
        $bucket = "case when pinned=1 then 'pinned' else coalesce(cast($key as char),'other') end";
        if (DB::getDriverName() === 'sqlite') {
            $bucket = str_replace(' as char', ' as text', $bucket);
        }
        $q->orderByDesc('pinned');
        if ($group === 'none') {
            $q->selectRaw(
                "case when pinned=1 then 'pinned' else 'other' end as bucket, case when pinned=1 then ? else ? end as bucket_total",
                [$pins, $total - $pins],
            );
        } else {
            $q->selectRaw("$bucket AS bucket,count(*) over(partition by $bucket) as bucket_total")->orderBy(
                'bucket',
            );
        }
        if ($sort === 'relevance' && isset($f['q'])) {
            self::rank($q, $f['q']);
        }
        match ($sort) {
            'oldest' => $q->orderBy('notes.created_at'),
            'created' => $q->orderByDesc('notes.created_at'),
            'viewed' => $q->orderByDesc('last_viewed_at'),
            'title' => $q->orderBy('title'),
            'desc' => $q->orderByDesc('title'),
            'manual' => $q->orderBy('notes.collection_id')->orderBy('position')->orderBy('notes.id'),
            default => $q->orderByDesc('notes.updated_at'),
        };
        $page = $q
            ->orderByDesc('notes.id')
            ->paginate(24, total: $key === 'membership.bucket' ? null : $total)
            ->withQueryString();
        $ids = $page->getCollection()->modelKeys();
        $types = DB::table('note_content_types')->whereIn('note_id', $ids)->get()->groupBy('note_id');
        $legacy = Note::ownedBy($this->owner)
            ->whereIn('id', $ids)
            ->where('schema_version', 0)
            ->get()
            ->keyBy('id');
        foreach ($page as $n) {
            $n->kinds = $types->get($n->id, collect())->pluck('type')->all();
            $n->summary = Str::squish($n->excerpt ?: ($n->summary ?: $legacy->get($n->id)?->preview() ?? ''));
        }
        return compact('total', 'pins', 'page', 'group');
    }
    public function navigation(): array
    {
        $owner = $this->owner;
        $all = Note::ownedBy($owner);
        $active = (clone $all)->published();
        $counts = (array) (clone $active)
            ->selectRaw(
                "count(*) as total, sum(pinned) as pinned,sum(favorite) as favorite,sum(case when collection_id is null then 1 else 0 end) as unorganized",
            )
            ->first()
            ->getAttributes();
        $counts[''] = $counts['total'];
        $counts['drafts'] = (clone $all)->where('is_draft', 1)->count();
        $counts['archive'] = (clone $all)->where(['archived' => true, 'is_draft' => false])->count();
        foreach ($this->folders as $item) {
            $item->total = 0;
        }
        foreach (
            (clone $active)
                ->whereNotNull('collection_id')
                ->selectRaw('collection_id,count(*) as total')
                ->groupBy('collection_id')
                ->get()
            as $row
        ) {
            foreach ($this->trail($row->collection_id) as $item) {
                $item->total += $row->total;
            }
        }
        $tags = Tag::where('user_id', $owner->id)
            ->withCount(['notes' => fn($q) => $q->ownedBy($owner)->published()])
            ->orderBy('name')
            ->get(['id', 'name', 'color'])
            ->keyBy('id');
        $tracks = Track::orderBy('title')->pluck('title', 'id');
        $lessons = Lesson::where(
            fn($q) => $q
                ->whereIn('id', (clone $all)->select('lesson_id'))
                ->orWhereIn(
                    'id',
                    DB::table('note_lesson')
                        ->whereIn('note_id', (clone $all)->select('id'))
                        ->select('lesson_id'),
                ),
        )
            ->orderBy('title')
            ->pluck('title', 'id');
        $languages = DB::table('note_languages')
            ->whereIn('note_id', (clone $all)->select('id'))
            ->distinct()
            ->orderBy('language')
            ->pluck('language');
        $folders = $this->folders;
        return compact('counts', 'tags', 'tracks', 'lessons', 'languages', 'folders');
    }
}
