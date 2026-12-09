<?php

namespace App\Console\Commands;

use App\Application\Learning\PlannerPractice;
use App\Models\PracticeAttempt;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class BackfillPlannerPractice extends Command
{
    protected $signature = 'planner:backfill-practice';

    protected $description = 'Record eligible historical practice in the study calendar';

    public function handle(): int
    {
        PracticeAttempt::whereNotNull('completed_at')->whereNull('planner_submitted_at')
            ->whereNull('planner_passed_at')->where('score', '>=', PlannerPractice::PASS_SCORE)
            ->eachById(function (PracticeAttempt $attempt): void {
                DB::transaction(fn () => PlannerPractice::record(PracticeAttempt::lockForUpdate()->findOrFail($attempt->id)), 3);
            });
        $this->info('Historical practice processed.');

        return self::SUCCESS;
    }
}
