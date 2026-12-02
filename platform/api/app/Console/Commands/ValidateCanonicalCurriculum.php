<?php

namespace App\Console\Commands;

use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\Catalog\CurriculumValidationException;
use App\Domain\Curriculum\Catalog\CurriculumValidator;
use Illuminate\Console\Command;

final class ValidateCanonicalCurriculum extends Command
{
    protected $signature = 'curriculum:validate';

    protected $description = 'Validate the repository-owned curriculum catalog without changing the database';

    public function handle(CurriculumCatalog $catalog, CurriculumValidator $validator): int
    {
        try {
            $lessons = $catalog->lessons();
            $validator->validate($lessons);
        } catch (CurriculumValidationException $exception) {
            foreach ($exception->errors as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $this->info('Canonical curriculum is valid: '.count($lessons).' lessons.');

        return self::SUCCESS;
    }
}
