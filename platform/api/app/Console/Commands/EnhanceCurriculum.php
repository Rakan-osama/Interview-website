<?php

namespace App\Console\Commands;

use App\Domain\Curriculum\Catalog\CurriculumPublisher;
use App\Domain\Curriculum\ProjectWalkthrough;
use Database\Seeders\CurriculumEnhancementSeeder;
use Database\Seeders\PracticeQuestionSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

final class EnhanceCurriculum extends Command
{
    protected $signature = 'curriculum:enhance {--dry-run : Validate the catalog and show publication changes}';

    protected $description = 'Publish teaching improvements and role paths while retaining learner records and historical question sets';

    public function handle(CurriculumPublisher $publisher): int
    {
        if ($errors = ProjectWalkthrough::validate()) {
            foreach ($errors as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        if ($this->option('dry-run')) {
            $this->line(json_encode($publisher->publish(true), JSON_THROW_ON_ERROR));

            return self::SUCCESS;
        }
        DB::transaction(function () use ($publisher): void {
            $publisher->publish();
            app(PracticeQuestionSeeder::class)->run();
            app(CurriculumEnhancementSeeder::class)->run();
        });
        $this->info('Curriculum enhanced. Existing lesson identities and historical attempts retained; editorial review remains pending.');

        return self::SUCCESS;
    }
}
