<?php
namespace App\Console\Commands;
use App\Models\Note;
use App\Services\Notes\{Convert, Document, Workspace};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ConvertNotes extends Command
{
    protected $signature = "notes:convert {--apply}";
    protected $description = "Check legacy notes, or preserve and convert them with --apply";
    public function handle(): int
    {
        $count = $failed = 0;
        foreach (Note::withTrashed()->where("schema_version", 0)->lazyById() as $n) {
            try {
                DB::transaction(function () use ($n) {
                    $note = Note::withTrashed()->lockForUpdate()->findOrFail($n->id);
                    if ($note->schema_version) {
                        return;
                    }
                    $doc = Convert::existing($note);
                    (new Document())->check($doc);
                    if (!$this->option("apply")) {
                        return;
                    }
                    DB::table("note_legacy_sources")->insert([
                        "note_id" => $note->id,
                        "body" => $note->body,
                        "body_is_markdown" => $note->body_is_markdown,
                        "document" => $note->getRawOriginal("document"),
                    ]);
                    Workspace::record($note, $doc, "migration");
                });
                $count++;
            } catch (\Throwable $e) {
                $failed++;
                $this->error("Note $n->id retained in original format. " . get_class($e) . " line " . $e->getLine());
                logger()->warning("Note conversion skipped", ["note" => $n->id, "error" => get_class($e)]);
            }
        }
        $this->info(($this->option("apply") ? "Converted" : "Validated") . " $count. Failed $failed.");
        return (int) ($failed > 0);
    }
}
