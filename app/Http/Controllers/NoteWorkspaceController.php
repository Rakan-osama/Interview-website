<?php
namespace App\Http\Controllers;

use App\Models\Note;
use App\Services\Notes\{Convert, Document, Workspace};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;

final class NoteWorkspaceController extends Controller
{
    private function owned($id): Note
    {
        return Note::ownedBy(auth()->user())->findOrFail($id);
    }
    public function write(Request $r, ?int $note = null)
    {
        Document::ensure(strlen($r->getContent()) < 3200000, "Document request is too large.");
        $input = json_decode($r->getContent(), true, 128);
        Document::ensure(is_array($input) && ($input["version"] ?? null) === 1, "Unsupported note version.");
        $n = Workspace::commit($r->user(), $note, $input, $input["manual"] ?? false ? "manual" : "auto");
        return response()->json(["id" => $n->id, "revision" => $n->revision, "draft" => $n->is_draft]);
    }
    public function import(Request $r)
    {
        $data = json_decode($r->getContent(), true);
        $source = validator(is_array($data) ? $data : [], ["source" => "required|string|max:500000"])->validate()[
            "source"
        ];
        try {
            $doc = Convert::markdown($source);
        } catch (\Throwable) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                "source" => "Unsupported Markdown structure. Check the source and try again.",
            ]);
        }
        (new Document())->check($doc);
        return response()->json($doc);
    }
    public function reviews(int $note)
    {
        $this->owned($note);
        return DB::table("note_review_states")->where("note_id", $note)->get()->keyBy("block_id");
    }
    public function mark(Request $r, int $note, string $block)
    {
        return DB::transaction(function()use($r,$note,$block){
            $n=Note::ownedBy($r->user())->lockForUpdate()->findOrFail($note);
            $doc=(new Document())->check($n->content??[]);
            abort_unless(isset($doc->reviews[$block]),404);
            $fields=$r->validate(['status'=>'required|in:new,revision,understood','personal'=>'nullable|string|max:20000','answer_only'=>'sometimes|boolean']);
            $where=['note_id'=>$note,'block_id'=>$block];
            $update=['personal'=>$fields['personal']??'','updated_at'=>now()];
            if(!$r->boolean('answer_only'))$update['status']=$fields['status'];
            DB::table('note_review_states')->updateOrInsert($where,$update);
            if(!$r->boolean('answer_only'))\App\Services\Notes\LibraryIndex::status($n,$doc,$block);
            return response()->json(['saved'=>true]);
        });
    }
    public function collection(Request $r)
    {
        $data = $r->validate(["name" => "required|string|max:80"]);
        DB::transaction(function()use($r,$data){
            $id=$r->user()->id;
            DB::table('users')->where('id',$id)->lockForUpdate()->first();
            DB::table('note_collections')->updateOrInsert($data+['user_id'=>$id,'parent_id'=>null],[]);
        });
        return back();
    }
    public function color(Request $r, int $tag)
    {
        $data = $r->validate(["color" => 'required|regex:/^#[0-9a-fA-F]{6}$/D']);
        \App\Models\Tag::where("user_id", $r->user()->id)->findOrFail($tag)->forceFill($data)->save();
        return back();
    }
    public function duplicate(int $note)
    {
        $source = $this->owned($note);
        $snapshot = Workspace::snapshot($source);
        $snapshot["title"] = Str::limit($source->title, 245, "") . " (copy)";
        $snapshot["favorite"] = $snapshot["archived"] = $snapshot["pinned"] = false;
        $snapshot['content']=Convert::existing($source);
        $doc = (new Document())->check($snapshot["content"]);
        $copy = DB::transaction(function () use ($snapshot, $source, $doc) {
            $copy = $source->replicate([
                "source_key",
                "content",
                "document",
                "body",
                "draft_key",
                "search_text",
                "summary",
            ]);
            $copy
                ->forceFill([
                    "title" => $snapshot["title"],
                    "favorite" => false,
                    "pinned" => false,
                    "archived" => false,
                    "review_status"=>"new", "manual_review"=>false,"last_reviewed_at"=>null,"next_review_date"=>null,"last_viewed_at"=>null,"position"=>0,
                    "revision" => 0,
                    "body" => "",
                    "body_is_markdown" => false,
                ])
                ->save();
            $copy->additionalLessons()->attach($snapshot['lesson_ids']);
            $copy->tags()->attach($source->tags->modelKeys());
            $json = Workspace::json($snapshot["content"]);
            $attachments = [];
            foreach (
                DB::table("note_attachments")->where("note_id", $source->id)->whereIn("id", $doc->files)->get()
                as $f
            ) {
                $new = (string) Str::uuid();
                abort_unless(Storage::disk("local")->copy("notes/$source->id/$f->id", "notes/$copy->id/$new"), 503);
                $json = str_replace('"file":"' . $f->id . '"', '"file":"' . $new . '"', $json);
                $f->id = $new;
                $f->note_id = $copy->id;
                $attachments[] = (array) $f;
            }
            DB::table("note_attachments")->insert($attachments);
            Workspace::record($copy, json_decode($json, true, 128), "duplicate");
            return $copy;
        });
        return response()->json(["id" => $copy->id]);
    }
    public function lookup(Request $r)
    {
        if ($r->query("type") === "lesson") {
            return DB::table("lessons")->whereNull("retired_at")
                ->orderBy("title")
                ->get(["id", "title"]);
        }
        $q = $r->validate(["q" => "nullable|string|max:160"])["q"] ?? "";
        return Note::ownedBy($r->user())
            ->published()
            ->where("title", "like", "%" . $q . "%")
            ->orderBy("title")
            ->limit(200)
            ->get(["id", "title"]);
    }
    public function lesson(int $id)
    {
        $l = \App\Models\Lesson::with("group.track")->whereNull("retired_at")->findOrFail($id);
        return to_route("lessons.show", [$l->group->track->slug, $l->slug]);
    }
    public function history(int $note)
    {
        $this->owned($note);
        return DB::table("note_revisions")
            ->where("note_id", $note)
            ->latest("revision")
            ->get(["revision", "created_at", "kind"]);
    }
    public function version(int $note, int $revision)
    {
        $this->owned($note);
        $snapshot = DB::table("note_revisions")
            ->where(["note_id" => $note, "revision" => $revision])
            ->value("snapshot");
        abort_unless($snapshot, 404);
        return response()->json(json_decode($snapshot, true));
    }
    public function original(int $note)
    {
        $this->owned($note);
        $source = DB::table("note_legacy_sources")->where("note_id", $note)->first();
        abort_unless($source, 404);
        return response()->json($source)->header("Content-Disposition", 'attachment; filename="original.json"');
    }
    public function upload(Request $r, int $note)
    {
        $this->owned($note);
        $f = $r->validate(["file" => "required|file|max:10240"])["file"];
        $ext = strtolower($f->getClientOriginalExtension());
        $mime = $f->getMimeType();
        $types = [
            "jpg" => "image/jpeg",
            "jpeg" => "image/jpeg",
            "webp" => "image/webp",
            "png" => "image/png",
            "gif" => "image/gif",
            "pdf" => "application/pdf",
        ];
        if (isset($types[$ext])) {
            Document::ensure($mime === $types[$ext], "Unexpected file type.");
            if ($ext !== "pdf") {
                $size = @getimagesize($f->path());
                Document::ensure($size && $size[0] * $size[1] <= 30000000, "Image is invalid or too large.");
            }
        } else {
            Document::ensure(
                in_array(
                    $ext,
                    explode(
                        " ",
                        "md txt json csv log php js ts py java sql html css xml yaml yml sh ps1 go rs rb c cpp cs jsx tsx vue dockerfile",
                    ),
                ) || strtolower($f->getClientOriginalName()) === "dockerfile",
                "Unsupported file type.",
            );
            $s = $f->getContent();
            Document::ensure(
                !str_contains($s, chr(0)) && mb_check_encoding($s, "UTF-8"),
                "Source files must contain UTF-8 text.",
            );
            $mime = "text/plain";
        }
        $id = (string) Str::uuid();
        $name = Str::limit(preg_replace("/[^\pL\pN ._()-]/u", "_", $f->getClientOriginalName()), 180, "");
        abort_unless($f->storeAs("notes/" . $note, $id, "local"), 503);
        DB::table("note_attachments")->insert([
            "id" => $id,
            "note_id" => $note,
            "name" => $name,
            "mime" => $mime,
            "bytes" => $f->getSize(),
            "created_at" => now(),
        ]);
        return response()->json(["file" => $id, "name" => $name, "image" => str_starts_with($mime, "image/")]);
    }
    public function download(int $note, string $file)
    {
        $this->owned($note);
        $f = DB::table("note_attachments")
            ->where(["note_id" => $note, "id" => $file])
            ->first();
        abort_unless($f, 404);
        return Storage::disk("local")->response(
            "notes/$note/$file",
            $f->name,
            [
                "Content-Type" => $f->mime,
                "X-Content-Type-Options" => "nosniff",
                "Cache-Control" => "private, no-store",
                "Content-Security-Policy" => "default-src 'none'; sandbox",
            ],
            str_starts_with($f->mime, "image/") && !request()->has("download") ? "inline" : "attachment",
        );
    }
}
