<?php

use App\Services\FintechCurriculum;
use Illuminate\Support\Facades\Artisan;

Artisan::command('fintech:publish {--dry-run} {--batch=}', function (FintechCurriculum $curriculum) {
    $dry = $this->option('dry-run');
    $counts = $curriculum->publish($dry, $this->option('batch'));
    $this->info(($dry ? 'Validated ' : 'Published ').json_encode($counts));
})->purpose('Validate or publish approved fintech releases without replacing existing rows');
