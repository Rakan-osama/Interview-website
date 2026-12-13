<?php

namespace App\Console\Commands;

use App\Domain\Curriculum\Catalog\QuestionSetAudit;
use Illuminate\Console\Command;

final class CurriculumReport extends Command
{
    protected $signature = 'curriculum:report {--strict : Fail on unresolved editorial findings}';
    protected $description = 'Compare compiled lessons with published question sets without changing data';

    public function handle(QuestionSetAudit $audit): int
    {
        $report = $audit->compare();
        $this->line(json_encode($report, JSON_THROW_ON_ERROR));
        $findings = $report['findings'];

        return isset($findings['versionConflict']) || ($this->option('strict') && $findings) ? self::FAILURE : self::SUCCESS;
    }
}
