<?php

namespace App\Console\Commands;

use App\Domain\Curriculum\Catalog\CurriculumPublisher;
use App\Domain\Curriculum\Catalog\CurriculumValidationException;
use Illuminate\Console\Command;

final class PublishCanonicalCurriculum extends Command
{
    protected $signature = 'curriculum:publish {--dry-run : Validate and report changes without writing them}';

    protected $description = 'Publish the repository-owned curriculum catalog idempotently';

    public function handle(CurriculumPublisher $publisher): int
    {
        try {
            $result = $publisher->publish((bool) $this->option('dry-run'));
        } catch (CurriculumValidationException $exception) {
            foreach ($exception->errors as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $this->table(['Catalog', 'Created', 'Changed', 'Unchanged', 'Changed tracks'], [[
            $result['catalogLessons'], $result['created'], $result['changed'], $result['unchanged'], $result['changedTracks'],
        ]]);
        $this->info($this->option('dry-run') ? 'Dry run complete; no database rows changed.' : 'Canonical curriculum published.');

        return self::SUCCESS;
    }
}
