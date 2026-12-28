<?php
namespace App\Http\Controllers;
use App\Models\{Note, Tag, User};
use App\Services\Notes\{LibraryQuery, LibraryIndex, Document, Workspace, Convert, LibraryExport};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class LibraryController extends Controller
{
    public function preferences(Request $r)
    {
        $values = LibraryQuery::preferences($r->all());
        return DB::transaction(function () use ($r, $values) {
            $id = $r->user()->id;
            User::lockForUpdate()->findOrFail($id);
            $settings = (new LibraryQuery($r->user()))->preferences;
            DB::table('note_preferences')->updateOrInsert(
                ['user_id' => $id],
                ['settings' => Workspace::json($values + $settings)],
            );
            return ['saved' => true];
        });
    }
    public function manage(Request $r, string $resource)
    {
        return DB::transaction(function () use ($r, $resource) {
            $owner = User::lockForUpdate()->findOrFail($r->user()->id);
            $lib = new LibraryQuery($owner);
            return match ($resource) {
                'collections' => $this->folders($r, $lib),
                'tags' => $this->tags($r, $lib),
                'smart' => $this->smart($r, $lib),
                'notes' => $this->notes($r, $lib),
            };
        }, 3);
    }
    private function folders(Request $r, LibraryQuery $lib)
    {
        $data = $r->validate([
            'id' => 'nullable|integer',
            'action' => 'required|in:save,remove,reorder',
            'name' => 'required_if:action,save|string|max:80',
            'icon' => 'sometimes|regex:/^[a-z0-9-]{1,32}$/',
            'color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'parent_id' => 'nullable|integer',
            'before' => 'nullable|integer',
            'delete_notes' => 'boolean',
            'confirm' => 'accepted_if:action,remove',
        ]);
        $id = $r->integer('id') ?: null;
        $target = $r->integer('parent_id') ?: null;
        $tree = $lib->folders;
        $action = $data['action'];
        abort_if(
            ($id && !isset($tree[$id])) ||
                (!$id && $action !== 'save') ||
                ($target && !isset($tree[$target])),
            404,
        );
        $branch = $id ? $lib->descendants($id) : [];
        Document::ensure(!in_array($target, $branch), 'Choose a folder outside this branch.');
        $table = DB::table('note_collections')->where('user_id', $lib->owner->id);
        $siblings = (clone $table)->where('parent_id', $target);
        if ($action === 'remove') {
            $destroy = $r->boolean('delete_notes');
            $ids = $destroy ? $branch : [$id];
            $q = Note::ownedBy($lib->owner)->whereIn('collection_id', $ids);
            $affected = (clone $q)->lockForUpdate()->pluck('id');
            if ($destroy) {
                Document::ensure(
                    $r->input('confirm_name') === $tree[$id]->name,
                    'Type the exact collection name.',
                );
                $q->delete();
            } else {
                $names = (clone $table)->where('parent_id', $id)->pluck('name');
                Document::ensure(
                    !(clone $siblings)->where('id', '!=', $id)->whereIn('name', $names)->exists(),
                    'Rename conflicting folders before moving.',
                );
                (clone $table)->where('parent_id', $id)->update(['parent_id' => $target]);
                DB::table('notes')
                    ->whereIn('id', $affected)
                    ->update(['collection_id' => $target]);
                (clone $table)->where('id', $id)->delete();
            }
            LibraryIndex::changed($affected);
            if ($destroy) {
                $levels = collect($branch)->groupBy(fn($key) => count($lib->trail($key)))->sortKeysDesc();
                foreach ($levels as $level) {
                    (clone $table)->whereIn('id', $level)->delete();
                };
            }
            return ['affected' => $affected->count()];
        }
        $name = $data['name'] ?? $tree[$id]->name;
        Document::ensure(
            !(clone $siblings)
                ->when($id, fn($q) => $q->where('id', '!=', $id))
                ->where('name', $name)
                ->exists(),
            'A folder with that name already exists here.',
        );
        $values = ['parent_id' => $target, 'name' => $name] + $r->only(['icon', 'color']);
        if (!$id || $tree[$id]->parent_id != $target) {
            $values['position'] = 1 + (clone $siblings)->max('position');
        }
        if ($id) {
            (clone $table)->where('id', $id)->update($values);
        } else {
            $id = DB::table('note_collections')->insertGetId($values + ['user_id' => $lib->owner->id]);
        }
        if ($action === 'reorder') {
            $this->order($siblings, $table, $id, $r->integer('before'));
        }
        return ['id' => $id];
    }
    private function order($siblings, $table, $id, $before)
    {
        $ids = (clone $siblings)
            ->where('id', '!=', $id)
            ->orderBy('position')
            ->orderBy('id')
            ->pluck('id')
            ->all();
        $at = $before ? array_search($before, $ids) : count($ids);
        Document::ensure($at !== false, 'Choose a position in the same folder.');
        array_splice($ids, $at, 0, [$id]);
        foreach (array_chunk($ids, 200, true) as $chunk) {
            $case = 'CASE id ';
            foreach ($chunk as $pos => $key) {
                $case .= 'WHEN ' . (int) $key . ' THEN ' . ($pos + 1) . ' ';
            }
            (clone $table)->whereIn('id', $chunk)->update(['position' => DB::raw($case . 'END')]);
        }
    }
    private function tags(Request $r, LibraryQuery $lib)
    {
        $r->validate([
            'id' => 'nullable|integer',
            'action' => 'required|in:save,merge',
            'name' => ['required_if:action,save', 'string', 'max:40', 'not_regex:/,/'],
            'color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'target' => 'required_if:action,merge|integer',
        ]);
        $tags = Tag::where('user_id', $lib->owner->id);
        $tag = $r->integer('id') ? (clone $tags)->findOrFail($r->integer('id')) : new Tag();
        $ids = $tag->exists ? $tag->notes()->ownedBy($lib->owner)->lockForUpdate()->pluck('notes.id') : [];
        if ($r->input('action') === 'merge') {
            $target = $tags->findOrFail($r->integer('target'));
            Document::ensure($tag->exists && $target->id !== $tag->id, 'Choose a different tag.');
            foreach ($ids->chunk(400) as $batch) {
                DB::table('note_tag')->insertOrIgnore($batch->map(fn ($id) => [
                    'note_id' => $id, 'tag_id' => $target->id,
                ])->values()->all());
            }
            DB::table('note_tag')->where('tag_id', $tag->id)->delete();
            $tag->delete();
            $changed = [];
            foreach (DB::table('note_saved_filters')->where('user_id', $lib->owner->id)->get() as $s) {
                $f = json_decode($s->filters, true);
                $original = $f;
                if (isset($f['tags'])) {
                    $f['tags'] = array_values(
                        array_unique(array_map(fn($id) => $id == $tag->id ? $target->id : $id, $f['tags'])),
                    );
                }
                if (($f['tag'] ?? null) === $tag->name) {
                    $f['tag'] = $target->name;
                }
                if ($f !== $original) {
                    $changed[] = ['id' => $s->id, 'user_id' => $s->user_id, 'name' => $s->name, 'filters' => Workspace::json($f)];
                }
            }
            foreach (array_chunk($changed, 200) as $batch) {
                DB::table('note_saved_filters')->upsert($batch, ['id'], ['filters']);
            }
        } else {
            $name = Str::lower(trim($r->input('name')));
            Document::ensure(
                !$tags
                    ->where('name', $name)
                    ->when($tag->exists, fn($q) => $q->whereKeyNot($tag->id))
                    ->exists(),
                'Use Merge to combine existing tags.',
            );
            $tag->forceFill([
                'user_id' => $lib->owner->id,
                'name' => $name,
                'color' => $r->input('color', $tag->color),
            ])->save();
            if (!$tag->wasChanged('name')) {
                $ids = [];
            }
        }
        LibraryIndex::changed($ids);
        return ['saved' => true];
    }
    private function smart(Request $r, LibraryQuery $lib)
    {
        $r->validate([
            'id' => 'nullable|integer',
            'action' => 'required|in:save,remove',
            'filters' => 'array',
            'name' => 'required_if:action,save|string|max:80',
        ]);
        $table = DB::table('note_saved_filters')->where('user_id', $lib->owner->id);
        $id = $r->integer('id');
        if ($id) {
            abort_unless((clone $table)->where('id', $id)->exists(), 404);
        }
        if ($r->input('action') === 'remove') {
            abort_unless($id, 422);
            $table->where('id', $id)->delete();
        } else {
            Document::ensure(
                !(clone $table)->where('name', $r->input('name'))->where('id', '!=', $id)->exists(),
                'That name is in use.',
            );
            $values = [
                'name' => $r->input('name'),
                'filters' => Workspace::json(LibraryQuery::filters($r->input('filters', []))),
            ];
            if ($id) {
                $table->where('id', $id)->update($values);
            } else {
                DB::table('note_saved_filters')->insert($values + ['user_id' => $lib->owner->id]);
            }
        }
        return ['saved' => true];
    }

    public function restoreStudy(Request $r, int $note)
    {
        $data = $r->validate([
            'status' => ['required', Rule::in(array_keys(LibraryIndex::STATUSES))],
            'due' => 'nullable|date_format:Y-m-d',
            'last' => 'nullable|date_format:Y-m-d H:i:s',
            'manual' => 'required|boolean',
        ]);
        $n = Note::ownedBy($r->user())->findOrFail($note);
        DB::table('notes')
            ->where('id', $n->id)
            ->update([
                'review_status' => $data['status'],
                'manual_review' => $data['manual'],
                'next_review_date' => $data['due'] ?? null,
                'last_reviewed_at' => $data['last'] ?? null,
            ]);
        return ['saved' => true];
    }
    public function impact(Request $r, int $id)
    {
        $lib = new LibraryQuery($r->user());
        abort_unless(isset($lib->folders[$id]), 404);
        $branch = $lib->descendants($id);
        return [
            'folders' => count($branch) - 1,
            'notes' => Note::ownedBy($lib->owner)->whereIn('collection_id', $branch)->count(),
        ];
    }
    private function notes(Request $r, LibraryQuery $lib)
    {
        $r->validate([
            'ids' => 'required_unless:all,true|array',
            'ids.*' => 'integer|distinct|min:1',
            'all' => 'boolean',
            'filters' => 'array',
            'exclude' => 'array',
            'exclude.*' => 'integer',
            'action' => 'required|in:move,add,remove,pinned,favorite,review,archive,delete,export,reorder',
            'value' => 'required_if:action,pinned,favorite,archive|boolean',
            'collection' => 'nullable|integer',
            'before' => 'nullable|integer',
            'tags' => 'required_if:action,add,remove|array|max:12',
            'tags.*' => 'integer|distinct',
            'status' => ['required_if:action,review', Rule::in(array_keys(LibraryIndex::STATUSES))],
            'due' => 'nullable|date_format:Y-m-d',
            'confirm' => 'accepted_if:action,delete',
            'expected' => 'required_if:all,true|integer',
            'revision' => 'sometimes|integer',
        ]);
        $action = $r->input('action');
        if ($r->boolean('all')) {
            $q = $lib
                ->query(LibraryQuery::filters($r->input('filters', [])))
                ->whereNotIn('notes.id', $r->input('exclude', []));
            $expected = $r->integer('expected');
        } else {
            $q = Note::ownedBy($lib->owner)->whereKey($r->input('ids'));
            $expected = count($r->input('ids'));
        }
        $ids = $q->orderBy('id')->lockForUpdate()->pluck('notes.id');
        abort_if(
            !$ids->count() || $ids->count() !== $expected,
            409,
            'Selection changed. Refresh and select again.',
        );
        $table = DB::table('notes')->where('user_id', $lib->owner->id);
        $rows = (clone $table)->whereIn('id', $ids);
        if ($r->has('revision')) {
            abort_unless(
                $ids->count() === 1 && $rows->value('revision') === $r->integer('revision'),
                409,
                'This note has changed. Refresh the library.',
            );
        }
        if ($action === 'export') {
            return LibraryExport::download($lib->owner, $ids);
        }
        if ($action === 'delete') {
            $q->delete();
        } elseif ($action === 'move') {
            $destination = $r->integer('collection') ?: null;
            abort_if($destination && !isset($lib->folders[$destination]), 404);
            $position = (clone $table)->where('collection_id', $destination)->max('position') + 1;
            $rows->update(['collection_id' => $destination, 'position' => $position]);
        } elseif ($action === 'reorder') {
            abort_unless($ids->count() === 1, 422);
            $scope = (clone $table)
                ->whereNull('deleted_at')
                ->where('collection_id', $rows->value('collection_id'));
            $this->order($scope, $table, $ids[0], $r->integer('before'));
            return ['affected' => 1];
        } elseif ($action === 'review') {
            $status = $r->input('status');
            $rows->update([
                'review_status' => $status,
                'manual_review' => true,
                'last_reviewed_at' => $status === 'new' ? null : now(),
                'next_review_date' => $r->input('due'),
            ]);
            foreach ($ids->chunk(250) as $chunk) {
                DB::table('note_review_history')->insert(
                    $chunk
                        ->map(fn($v) => ['note_id' => $v, 'status' => $status, 'created_at' => now()])
                        ->values()
                        ->all(),
                );
            }
            return ['affected' => $ids->count()];
        } elseif (in_array($action, ['add', 'remove'])) {
            $tags = $r->input('tags');
            abort_unless(
                Tag::where('user_id', $lib->owner->id)->whereIn('id', $tags)->count() === count($tags),
                404,
            );
            if ($action === 'remove') {
                DB::table('note_tag')->whereIn('note_id', $ids)->whereIn('tag_id', $tags)->delete();
            } else {
                foreach ($ids->chunk(100) as $chunk) {
                    $links = [];
                    foreach ($chunk as $note) {
                        foreach ($tags as $tag) {
                            $links[] = ['note_id' => $note, 'tag_id' => $tag];
                        };
                    }
                    DB::table('note_tag')->insertOrIgnore($links);
                }
                Document::ensure(
                    !DB::table('note_tag')
                        ->whereIn('note_id', $ids)
                        ->groupBy('note_id')
                        ->havingRaw('count(*)>12')
                        ->exists(),
                    'A note can have up to 12 tags.',
                );
            }
        } else {
            if ($action === 'archive') {
                Document::ensure(
                    !(clone $rows)->where('is_draft', true)->exists(),
                    'Save drafts before archiving.',
                );
            }
            $rows->update([$action === 'archive' ? 'archived' : $action => $r->boolean('value')]);
        }
        LibraryIndex::changed($ids);
        return ['affected' => $ids->count()];
    }
}
