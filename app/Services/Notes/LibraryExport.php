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
        $file = tempnam(storage_path('framework'), 'notes');
        try {
            if ($multiple) {
                $archive = new ZipArchive();
                abort_unless($archive->open($file, ZipArchive::OVERWRITE) === true, 503);
            }
            $notes = Note::ownedBy($owner)->whereKey($ids->all())
                ->with(['tags:id,name', 'additionalLessons:id'])->lazyById(12);
            foreach ($notes->chunk(12) as $batch) {
                $states = DB::table('note_review_states')->whereIn('note_id', $batch->pluck('id')->all())
                    ->get(['note_id', 'block_id', 'personal', 'status'])->groupBy('note_id');
                foreach ($batch as $note) {
                    $tmp = $multiple ? tempnam(storage_path('framework'), 'note') : $file;
                    if ($multiple) {
                        $parts[] = $tmp;
                    }
                    $zip = new ZipArchive();
                    abort_unless($zip->open($tmp, ZipArchive::OVERWRITE) === true, 503);
                    $data = Workspace::snapshot($note);
                    $data['content'] = Convert::existing($note);
                    $doc = (new Document())->check($data['content']);
                    $data['reviews'] = $states->get($note->id, collect())->keyBy('block_id')
                        ->only(array_keys($doc->reviews))->map(fn ($row) => [
                            'block_id' => $row->block_id, 'personal' => $row->personal, 'status' => $row->status,
                        ]);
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
