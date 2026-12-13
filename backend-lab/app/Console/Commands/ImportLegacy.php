<?php

namespace App\Console\Commands;

use App\Services\LegacyImport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportLegacy extends Command
{
    protected $signature = 'legacy:import {directory} {--apply : Commit the transaction}';
    protected $description = 'Rehearse or apply the verified P00 snapshot to an isolated target';

    public function handle(LegacyImport $import): int
    {
        DB::disableQueryLog();
        if (! in_array(DB::connection()->getDatabaseName(), ['backend_lab', 'backend_lab_p02_test'], true)) {
            $this->error('Unexpected destination database.');
            return self::FAILURE;
        }

        try {
            DB::beginTransaction();
            $counts = $import->run($this->argument('directory'));
            foreach ($counts as $table => $count) {
                $this->line("$table $count");
            }
            if ($this->option('apply')) {
                DB::commit();
                $this->info('Committed.');
            } else {
                DB::rollBack();
                $this->info('Dry run rolled back. Auto-increment sequences may advance.');
            }
            return self::SUCCESS;
        } catch (Throwable $error) {
            if (DB::transactionLevel()) {
                try {
                    DB::rollBack();
                } catch (Throwable) {
                    DB::disconnect();
                }
            }
            // SQL exception messages may contain private data. Never print them.
            $report = 'rejections/'.now()->format('Ymd-His-u').'.json';
            $details = ['source' => $import->source, 'exception' => $error::class,
                'code' => $error->getCode(), 'line' => $error->getLine(),
                'reason' => $error::class === \RuntimeException::class ? $error->getMessage() : 'Validation or database failure'];
            Storage::disk('local')->put($report, json_encode($details, JSON_THROW_ON_ERROR));
            $this->error("Import aborted. See private $report");
            return self::FAILURE;
        }
    }
}
