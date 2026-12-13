<?php

namespace App\Console\Commands;

use App\Domain\Curriculum\Catalog\CurriculumPublisher;
use App\Domain\Curriculum\Catalog\QuestionSetAudit;
use App\Domain\Curriculum\ProjectWalkthrough;
use Database\Seeders\CurriculumEnhancementSeeder;
use Database\Seeders\PracticeQuestionSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class EnhanceCurriculum extends Command
{
    protected $signature = 'curriculum:enhance {--dry-run : Validate the catalog and show publication changes}';

    protected $description = 'Publish teaching improvements and role paths while retaining learner records and historical question sets';

    public function handle(CurriculumPublisher $publisher, QuestionSetAudit $audit): int
    {
        if ($errors = ProjectWalkthrough::validate()) {
            foreach ($errors as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        if ($this->option('dry-run')) {
            $preview = $audit->compare();
            $this->line(json_encode($publisher->publish(true) + [
                'newConcepts' => array_values(array_diff(array_keys(\App\Domain\Curriculum\AuthoredConcepts::workshops()), DB::table('concepts')->pluck('slug')->all())),
                'questionSets' => array_filter($preview['lessons'], fn ($row) => $row['newQuestions'] || $row['restore']),
                'editorialFindings' => $preview['counts'],
                'versionConflicts' => $preview['findings']['versionConflict'] ?? [],
            ], JSON_THROW_ON_ERROR));
            if (isset($preview['findings']['versionConflict'])) {
                return self::FAILURE;
            }

            return self::SUCCESS;
        }
        DB::transaction(function () use ($publisher, $audit): void {
            $conflicts = $audit->compare()['findings']['versionConflict'] ?? [];
            if ($conflicts) {
                throw new \RuntimeException('Advance immutable question versions before publishing '.implode(', ', $conflicts));
            }
            $publisher->publish();
            app(PracticeQuestionSeeder::class)->run();
            app(CurriculumEnhancementSeeder::class)->run();
        });
        $this->info('Curriculum enhanced. Existing lesson identities and historical attempts retained; editorial review remains pending.');

        return self::SUCCESS;
    }
}
