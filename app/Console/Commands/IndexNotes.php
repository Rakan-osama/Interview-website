<?php
namespace App\Console\Commands;
use App\Models\Note;
use App\Services\Notes\LibraryIndex;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

final class IndexNotes extends Command
{
    protected $signature = 'notes:index {--apply}';
    protected $description = 'Validate or refresh note search and library metadata';
    public function handle(): int
    {
        $apply = $this->option('apply');
        $count = $errors = 0;
        foreach (Note::query()->select('id')->lazyById(100) as $row) {
            try {
                DB::transaction(function () use ($row, $apply) {
                    $note = Note::lockForUpdate()->find($row->id);
                    if ($note) {
                        LibraryIndex::reindex($note, $apply);
                    }
                });
                $count++;
            } catch (\Throwable $e) {
                $this->error('Note ' . $row->id . ' ' . $e->getMessage());
                $errors++;
            }
        }
        $this->info(($apply ? 'Indexed ' : 'Validated ') . $count . ', failures ' . $errors);
        return $errors ? 1 : 0;
    }
}
