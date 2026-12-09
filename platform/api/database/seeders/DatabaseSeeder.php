<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SnapshotExistingCurriculumSeeder::class,
            LegacyContentSeeder::class,
            SoftwareEngineeringCurriculumSeeder::class,
            EnglishCurriculumSeeder::class,
            ProfessionalCurriculumSeeder::class,
            CompetencySeeder::class,
            CurriculumTaxonomySeeder::class,
            DocumentationCurriculumSeeder::class,
            PracticeQuestionSeeder::class,
            ProjectUpgradeSeeder::class,
            CurriculumEnhancementSeeder::class,
        ]);
    }
}
