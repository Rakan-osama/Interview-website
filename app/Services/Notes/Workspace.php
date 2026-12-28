<?php
namespace App\Services\Notes;

use App\Models\{Note, Tag, Lesson};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Exceptions\HttpResponseException;

final class Workspace
{
    public static function json($data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    public static function snapshot(Note $note): array
    {
        return $note->only([
            "title",
            "pinned",
            "track_id",
            "lesson_id",
            "book_id",
            "collection_id",
            "favorite",
            "archived",
            "content",
        ]) + [
            "version" => 1,
            "lesson_ids" => $note->exists ? $note->additionalLessons->modelKeys() : [],
            "tags" => $note->exists ? $note->tags->pluck("name")->all() : [],
        ];
    }
    public static function record(Note $note, array $content, string $kind): void
    {
        $doc = (new Document())->check($content);
        $links = array_unique($doc->links);
        $lessons = array_unique($doc->lessons);
        Document::ensure(
            !$lessons || Lesson::whereIn("id", $lessons)->count() === count($lessons),
            "Invalid lesson reference.",
        );
        $files = array_unique($doc->files);
        Document::ensure(
            !$links ||
                Note::withTrashed()
                    ->where("user_id", $note->user_id)
                    ->whereIn("id", $links)
                    ->where("is_draft", false)
                    ->count() === count($links),
            "Invalid note reference.",
        );
        Document::ensure(
            !$files ||
                DB::table("note_attachments")->where("note_id", $note->id)->whereIn("id", $files)->count() ===
                    count($files),
            "Invalid file reference.",
        );
        $row = DB::table("notes")->where("id", $note->id);
        $row->update(["content" => self::json($content), "schema_version" => 1, "revision" => $note->revision + 1,
            "summary" => $doc->summary(), "search_text" => $doc->text()]);
        LibraryIndex::sync($note,$content,$doc);
        $note->unsetRelations()->refresh()->load(["tags:id,name", "additionalLessons:id"]);
        DB::table("note_links")->where("note_id", $note->id)->delete();
        foreach (array_chunk($links, 400) as $targets) {
            DB::table("note_links")->insert(array_map(fn($target) => ["note_id" => $note->id, "target_id" => $target], $targets));
        }
        $history = DB::table("note_revisions")->where("note_id", $note->id);
        $last = (clone $history)->latest("id")->first(["id", "created_at", "kind"]);
        if (
            $kind === "auto" &&
            $last?->kind === "auto" &&
            intdiv(now()->timestamp, 300) ===
                intdiv(\Illuminate\Support\Carbon::parse($last->created_at)->timestamp, 300)
        ) {
            (clone $history)->where("id", $last->id)->delete();
        }
        $history->insert([
            "note_id" => $note->id,
            "revision" => $note->revision,
            "kind" => $kind,
            "snapshot" => self::json(self::snapshot($note)),
            "created_at" => now(),
        ]);
        $cut = (clone $history)->where("kind", "!=", "migration")->latest("id")->skip(100)->value("id");
        if ($cut) {
            $history->where("kind", "!=", "migration")->where("id", "<=", $cut)->delete();
        }
    }
    public static function commit($owner, ?int $id, array $input, string $kind): Note
    {
        $data = validator($input, [
            "title" => [$kind === "auto" ? "nullable" : "required", "string", "max:255"],
            "track_id" => "nullable|integer|exists:tracks,id",
            "lesson_id" => "nullable|integer|exists:lessons,id",
            "book_id" => "nullable|integer|exists:books,id",
            "lesson_ids"=>"array|max:50",
            "lesson_ids.*"=>"integer|distinct",
            "tags" => "array|max:12",
            "tags.*" => "string|max:40",
            "collection_id" => "nullable|integer",
            "favorite" => "boolean",
            "archived" => "boolean",
            "pinned" => "boolean",
            "content" => "required|array",
            "revision" => "required|integer|min:0",
            "draft_key" => [$id ? "nullable" : "required", "uuid"],
        ])->validate();
        return DB::transaction(function () use ($owner, $id, $data, $kind) {
            $query = Note::ownedBy($owner)->lockForUpdate();
            $n = $id ? $query->findOrFail($id) : $query->where("draft_key", $data["draft_key"])->first();
            if (!$n) {
                $n = new Note();
                $n->user_id = $owner->id;
                $n->body = "";
                $n->is_draft = true;
                $n->draft_key = $data["draft_key"];
                $n->revision = 0;
            }
            if ($n->revision !== (int) $data["revision"]) {
                throw new HttpResponseException(
                    response()->json(
                        ["message" => "This note has a newer version.", "id" => $n->id, "revision" => $n->revision],
                        409,
                    ),
                );
            }
            $track = $data["track_id"] ?? null;
            if ($lesson = $data["lesson_id"] ?? null) {
                $ref = Lesson::with("group")->findOrFail($lesson);
                Document::ensure(!$ref->retired_at || $ref->id === $n->lesson_id, "Choose an active lesson.");
                Document::ensure(!$track || (int) $track === $ref->group->track_id, "Select the matching track.");
                if ($lesson !== $n->lesson_id || $n->track_id || $track) {
                    $track = $ref->group->track_id;
                }
            }
            if ($collection = $data["collection_id"] ?? null) {
                Document::ensure(
                    DB::table("note_collections")
                        ->where(["user_id" => $owner->id, "id" => $collection])
                        ->exists(),
                    "Unknown collection.",
                );
            }
            $n->forceFill([
                "title" => trim($data["title"] ?? "") !== "" ? trim($data["title"]) : "Untitled",
                "track_id" => $track,
                "lesson_id" => $lesson,
                "book_id" => $data["book_id"] ?? null,
                "collection_id" => $collection,
                "is_draft" => $n->is_draft && $kind === "auto",
                "updated_at" => now(),
            ]);
            foreach (["pinned", "archived", "favorite"] as $key) {
                $n->$key = $data[$key] ?? false;
            }
            if ($n->exists && !$n->schema_version) {
                DB::table("note_legacy_sources")->insertOrIgnore([
                    "note_id" => $n->id,
                    "body" => $n->body,
                    "document" => $n->getRawOriginal("document"),
                    "body_is_markdown" => $n->body_is_markdown,
                ]);
            }
            $n->save();
            if(array_key_exists("lesson_ids",$data)){
                $ids=array_diff($data["lesson_ids"],[$lesson]);
                $current = $n->additionalLessons()->allRelatedIds()->all();
                $new = array_diff($ids, $current);
                Document::ensure(!$new || Lesson::whereIn("id",$new)->whereNull("retired_at")->count() === count($new),"Choose active lessons.");
                self::syncIds($n->additionalLessons(), $ids, $current);
            }elseif($lesson)$n->additionalLessons()->detach($lesson);
            $tags = collect($data["tags"] ?? [])
                ->map(fn($t) => Str::lower(trim($t)))
                ->reject(fn($s) => $s === "")
                ->uniqueStrict();
            if ($tags->isNotEmpty()) {
                Tag::upsert($tags->map(fn($name) => ["user_id" => $owner->id, "name" => $name])->values()->all(), ["user_id", "name"], ["name"]);
            }
            self::syncIds($n->tags(), $tags->isEmpty() ? [] : Tag::where("user_id", $owner->id)->whereIn("name", $tags)->pluck("id")->all());
            self::record($n, $data["content"], $kind);
            return $n;
        }, 3);
    }

    // These two pivots contain IDs only. Attach new rows in one insert under the note lock.
    public static function syncIds(\Illuminate\Database\Eloquent\Relations\BelongsToMany $relation, array $ids, ?array $current = null): void
    {
        $current ??= $relation->allRelatedIds()->all();
        if ($remove = array_diff($current, $ids)) {
            $relation->detach($remove);
        }
        if ($add = array_diff($ids, $current)) {
            $relation->attach(array_values($add));
        }
    }
}
