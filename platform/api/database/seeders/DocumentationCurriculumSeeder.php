<?php

namespace Database\Seeders;

use App\Domain\Curriculum\Catalog\CurriculumPublisher;
use Illuminate\Database\Seeder;

final class DocumentationCurriculumSeeder extends Seeder
{
    public function __construct(private readonly CurriculumPublisher $publisher) {}

    public function run(): void
    {
        $this->publisher->publish();
    }
}
