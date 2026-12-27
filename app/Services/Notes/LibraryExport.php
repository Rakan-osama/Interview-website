<?php
namespace App\Services\Notes;
use App\Models\Note;
use Illuminate\Support\Facades\{DB, Storage};
use ZipArchive;

final class LibraryExport
{
    public static function download($owner, $ids)
    {
        $parts = [];
        $multiple = count($ids) > 1;
        $file = tempnam(sys_get_temp_dir(), 'notes');
        try {
            if ($multiple) {
                $archive = new ZipArchive();
                abort_unless($archive->open($file, ZipArchive::OVERWRITE) === true, 503);
            }
            foreach (
                Note::ownedBy($owner)
                    ->whereKey($ids->all())
                    ->with(['tags', 'additionalLessons'])
                    ->lazyById(12)
                as $note
            ) {
                $tmp = $multiple ? tempnam(sys_get_temp_dir(), 'note') : $file;
                if ($multiple) {
                    $parts[] = $tmp;
                }
                $zip = new ZipArchive();
                abort_unless($zip->open($tmp, ZipArchive::OVERWRITE) === true, 503);
                $data = Workspace::snapshot($note);
                $data['content'] = Convert::existing($note);
                $doc = (new Document())->check($data['content']);
                $data['reviews'] = DB::table('note_review_states')
                    ->where('note_id', $note->id)
                    ->whereIn('block_id', array_keys($doc->reviews))
                    ->get(['block_id', 'personal', 'status'])
                    ->keyBy('block_id');
                $data['study'] = [
                    'status' => $note->review_status,
                    'due' => $note->next_review_date,
                    'last' => $note->last_reviewed_at,
                    'manual' => (bool) $note->manual_review,
                ];
                $zip->addFromString('note.json', Workspace::json($data));
                foreach (array_unique($doc->files) as $key) {
                    $path = Storage::disk('local')->path("notes/$note->id/$key");
                    abort_unless(
                        is_file($path) && $zip->addFile($path, "files/$key"),
                        409,
                        'An attachment is unavailable.',
                    );
                }
                abort_unless($zip->close(), 503);
                if ($multiple) {
                    abort_unless($archive->addFile($tmp, "note-$note->id.zip"), 503);
                }
            }
            if ($multiple) {
                abort_unless($archive->close(), 503);
            }
            return response()
                ->download($file, $multiple ? 'notes.zip' : 'note.zip', [
                    'Content-Type' => 'application/zip',
                    'Cache-Control' => 'private,no-store',
                ])
                ->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            if (is_file($file)) {
                unlink($file);
            }
            throw $e;
        } finally {
            foreach ($parts as $tmp) {
                if (is_file($tmp)) {
                    unlink($tmp);
                }
            }
        }
    }
}
